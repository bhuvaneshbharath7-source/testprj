<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LaraAdmin')</title>

    <!-- Tailwind CSS (Via CDN for simplicity, or use Vite) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- In a real Laravel app with Vite: -->
    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    
    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        
        .sidebar-link.active {
            background-color: rgb(239 246 255);
            color: rgb(37 99 235);
            border-right: 3px solid rgb(37 99 235);
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .toast {
            animation: slideIn 0.3s ease-out forwards;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <div id="app" class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 h-full hidden md:flex flex-col">
            <div class="p-6 flex items-center gap-3 border-b border-gray-100">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">L</div>
                <span class="text-xl font-bold text-gray-800">LaraAdmin</span>
            </div>
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-50 transition {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
                </a>
                <a href="{{ route('clients.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-50 transition {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <i data-lucide="users" class="w-5 h-5"></i> Clients
                </a>
                <a href="{{ route('debtors.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-50 transition {{ request()->routeIs('debtors.*') ? 'active' : '' }}">
                    <i data-lucide="user-minus" class="w-5 h-5"></i> Debtors
                </a>
                <a href="{{ route('agents.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-50 transition {{ request()->routeIs('agents.*') ? 'active' : '' }}">
                    <i data-lucide="briefcase" class="w-5 h-5"></i> Agents
                </a>
                <a href="{{ route('invoices.index') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 text-gray-600 rounded-lg hover:bg-gray-50 transition {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <i data-lucide="file-text" class="w-5 h-5"></i> Invoices
                </a>
            </nav>
            <div class="p-4 border-t border-gray-100">
                <form method="POST" action="#">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-600 rounded-lg hover:bg-red-50 transition">
                        <i data-lucide="log-out" class="w-5 h-5"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="relative flex flex-col flex-1 overflow-y-auto overflow-x-hidden">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 sticky top-0 z-30">
                <button class="md:hidden text-gray-600">
                    <i data-lucide="menu"></i>
                </button>
                <div class="flex items-center gap-4 ml-auto">
                    <div class="relative">
                        <button class="p-2 text-gray-500 hover:bg-gray-100 rounded-full relative">
                            <i data-lucide="bell" class="w-5 h-5"></i>
                            <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                        </button>
                    </div>
                    <div class="flex items-center gap-3 pl-4 border-l border-gray-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name ?? 'Admin User' }}</p>
                            <p class="text-xs text-gray-500">Administrator</p>
                        </div>
                        <div class="w-9 h-9 bg-gray-200 rounded-full overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff" alt="Admin">
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="w-full flex-grow p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
