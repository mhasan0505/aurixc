<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Aurixc Admin CMS</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Desktop Sidebar Collapse Styles */
        #admin-sidebar.collapsed {
            width: 5rem !important; /* w-20 */
        }
        #admin-sidebar.collapsed .sidebar-text {
            display: none !important;
        }
        #admin-sidebar.collapsed .sidebar-link {
            justify-content: center !important;
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        #admin-sidebar.collapsed .sidebar-collapsed-hide {
            display: none !important;
        }
        #admin-sidebar.collapsed .sidebar-collapsed-show {
            display: block !important;
        }
        #admin-sidebar:not(.collapsed) .sidebar-collapsed-show {
            display: none !important;
        }
        #admin-sidebar:not(.collapsed) .sidebar-collapsed-hide {
            display: block !important;
        }

        /* Ensure responsive table overflow across all admin views */
        .overflow-x-auto, .overflow-hidden:has(table) {
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        main table {
            min-width: 600px;
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex relative overflow-x-hidden">

    <!-- Mobile Off-Canvas Backdrop -->
    <div id="admin-sidebar-backdrop"
         class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-40 hidden opacity-0 transition-opacity duration-300 md:hidden"
         aria-hidden="true"></div>

    <!-- Collapsible & Responsive Sidebar -->
    <aside id="admin-sidebar"
           class="fixed inset-y-0 left-0 z-50 md:static w-64 bg-slate-900 text-slate-300 flex flex-col justify-between flex-shrink-0 min-h-screen border-r border-slate-800 -translate-x-full md:translate-x-0 transition-all duration-300 ease-in-out">
        <div>
            <!-- CMS Branding & Mobile Close -->
            <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 overflow-hidden group">
                    <div class="w-9 h-9 rounded-xl bg-[#F1C207] text-slate-950 font-black text-sm flex items-center justify-center shadow-xs shrink-0">
                        A
                    </div>
                    <div class="sidebar-text truncate">
                        <span class="font-bold text-sm text-white tracking-tight block leading-none">AURIXC</span>
                        <span class="text-[9px] uppercase tracking-widest text-slate-400 font-bold block leading-tight mt-0.5">
                            Admin Control Center
                        </span>
                    </div>
                </a>

                <!-- Close Button (Mobile Only) -->
                <button type="button" id="admin-sidebar-close-btn"
                        class="md:hidden p-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition focus:outline-none"
                        aria-label="Close Sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3 space-y-1.5 text-xs font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   title="Dashboard"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.dashboard') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="sidebar-text truncate">Dashboard</span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   title="Orders & Sales"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.orders.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    <span class="sidebar-text truncate">Orders &amp; Sales</span>
                </a>

                <a href="{{ route('admin.products.index') }}"
                   title="Products Catalog"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.products.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    <span class="sidebar-text truncate">Products Catalog</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   title="Categories"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.categories.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                    <span class="sidebar-text truncate">Categories</span>
                </a>

                <a href="{{ route('admin.banners.index') }}"
                   title="Hero Banners"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.banners.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="sidebar-text truncate">Hero Banners</span>
                </a>

                <a href="{{ route('admin.lookbooks.index') }}"
                   title="Lookbook Campaigns"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.lookbooks.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span class="sidebar-text truncate">Lookbook Campaigns</span>
                </a>

                <a href="{{ route('admin.coupons.index') }}"
                   title="Discount Coupons"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.coupons.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                    <span class="sidebar-text truncate">Discount Coupons</span>
                </a>

                <a href="{{ route('admin.customers.index') }}"
                   title="Customers"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.customers.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="sidebar-text truncate">Customers</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   title="Store &amp; Gateway Settings"
                   class="flex items-center space-x-3 px-3 py-2.5 rounded-xl transition sidebar-link {{ request()->routeIs('admin.settings.*') ? 'bg-[#F1C207]/15 text-[#F1C207] font-bold' : 'hover:bg-slate-800 text-slate-400 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <span class="sidebar-text truncate">Store Settings</span>
                </a>
            </nav>
        </div>

        <!-- Footer link & sign out -->
        <div class="p-3 border-t border-slate-800 space-y-1 text-xs">
            <a href="{{ route('home') }}" target="_blank" title="View Live Storefront" class="text-slate-400 hover:text-[#F1C207] transition px-3 py-2 rounded-xl hover:bg-slate-800 flex items-center space-x-3 sidebar-link">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                <span class="sidebar-text truncate">Live Storefront &rarr;</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" title="Sign Out" class="w-full text-left text-rose-400 hover:text-rose-300 px-3 py-2 rounded-xl hover:bg-slate-800 transition flex items-center space-x-3 sidebar-link">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="sidebar-text truncate">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Right Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Sidebar Toggle / Collapse Button -->
                <button type="button" id="admin-sidebar-toggle-btn"
                        class="p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition focus:outline-none flex items-center justify-center shrink-0"
                        aria-label="Toggle Sidebar"
                        title="Collapse / Expand Sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <h2 class="font-bold text-sm sm:text-base text-slate-800 truncate">
                    @yield('page-title', 'Administration Panel')
                </h2>
            </div>

            <div class="flex items-center space-x-3 sm:space-x-4 shrink-0">
                <span class="text-xs text-slate-500 hidden sm:inline">
                    Signed in as: <strong class="text-slate-800">{{ auth()->user()->name ?? 'Administrator' }}</strong>
                </span>
                <div class="w-8 h-8 rounded-full bg-slate-900 text-[#F1C207] flex items-center justify-center font-bold text-xs ring-2 ring-[#F1C207]/30 shadow-xs">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Flash alerts -->
        @if(session('success'))
            <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 px-4 sm:px-8 py-3 text-xs flex items-center space-x-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border-b border-rose-200 text-rose-800 px-4 sm:px-8 py-3 text-xs flex items-center space-x-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Main Body -->
        <main class="p-4 sm:p-6 lg:p-8 flex-1 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <!-- Sidebar Collapse & Mobile Drawer Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            const toggleBtn = document.getElementById('admin-sidebar-toggle-btn');
            const closeBtn = document.getElementById('admin-sidebar-close-btn');

            if (!sidebar || !toggleBtn) return;

            const isMobile = () => window.innerWidth < 768;

            // Restore desktop collapsed preference
            if (!isMobile() && localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                sidebar.classList.add('collapsed');
            }

            function openMobileSidebar() {
                sidebar.classList.remove('-translate-x-full');
                if (backdrop) {
                    backdrop.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        backdrop.classList.remove('opacity-0');
                    });
                }
                document.body.classList.add('overflow-hidden');
            }

            function closeMobileSidebar() {
                sidebar.classList.add('-translate-x-full');
                if (backdrop) {
                    backdrop.classList.add('opacity-0');
                    setTimeout(() => {
                        backdrop.classList.add('hidden');
                    }, 300);
                }
                document.body.classList.remove('overflow-hidden');
            }

            toggleBtn.addEventListener('click', function () {
                if (isMobile()) {
                    if (sidebar.classList.contains('-translate-x-full')) {
                        openMobileSidebar();
                    } else {
                        closeMobileSidebar();
                    }
                } else {
                    sidebar.classList.toggle('collapsed');
                    localStorage.setItem('admin_sidebar_collapsed', sidebar.classList.contains('collapsed'));
                }
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', closeMobileSidebar);
            }

            if (backdrop) {
                backdrop.addEventListener('click', closeMobileSidebar);
            }

            // Close on escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && isMobile() && !sidebar.classList.contains('-translate-x-full')) {
                    closeMobileSidebar();
                }
            });

            // Handle responsive resize events
            window.addEventListener('resize', function () {
                if (!isMobile()) {
                    sidebar.classList.remove('-translate-x-full');
                    if (backdrop) {
                        backdrop.classList.add('hidden', 'opacity-0');
                    }
                    document.body.classList.remove('overflow-hidden');

                    if (localStorage.getItem('admin_sidebar_collapsed') === 'true') {
                        sidebar.classList.add('collapsed');
                    } else {
                        sidebar.classList.remove('collapsed');
                    }
                } else {
                    sidebar.classList.remove('collapsed');
                    if (backdrop && backdrop.classList.contains('hidden')) {
                        sidebar.classList.add('-translate-x-full');
                    }
                }
            });
        });
    </script>

</body>
</html>
