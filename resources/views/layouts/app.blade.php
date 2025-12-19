<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $title ?? 'Dashboard Admin' }}</title>
    
    {{-- Font: Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')

    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Hilangkan scrollbar default tapi tetap bisa scroll */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 antialiased h-[100dvh] w-full flex overflow-hidden selection:bg-indigo-500 selection:text-white">

    {{-- ======================================================================
         SIDEBAR (KHUSUS DESKTOP / LAPTOP)
         Hidden di HP, Muncul di Layar Besar (lg)
    ====================================================================== --}}
    <aside class="hidden lg:flex flex-col w-64 bg-white border-r border-slate-200 h-full flex-shrink-0">
        
        {{-- Header Sidebar --}}
        <div class="h-20 flex items-center px-6 border-b border-slate-100 gap-3">
            {{-- Ganti src dengan logo anda --}}
            <div class="h-10 w-10 bg-indigo-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">A</div>
            <div>
                <h1 class="font-bold text-lg text-slate-800 leading-tight">RSIA ANDINI</h1>
                <p class="text-[10px] text-slate-500 font-medium tracking-wide">ADMIN PANEL</p>
            </div>
        </div>

        {{-- Menu Sidebar --}}
        <nav class="flex-1 overflow-y-auto py-6 px-3 space-y-1">
            
            {{-- 1. Dashboard --}}
            <a href="{{ route('dashboard') }}" 
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition-all font-medium text-sm
               {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                Dashboard
            </a>

            {{-- 2. Laporan --}}
            <a href="{{ route('complaint.index') }}" 
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition-all font-medium text-sm
               {{ request()->routeIs('complaint*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Laporan Masuk
            </a>

            {{-- 3. Saran (Ganti route jika sudah ada) --}}
            <a href="#" 
               class="flex items-center gap-3 px-3 py-3 rounded-lg transition-all font-medium text-sm
               {{ request()->routeIs('suggestion*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                Kotak Saran
            </a>
        </nav>

        {{-- Footer Sidebar (Logout Desktop) --}}
        <div class="p-4 border-t border-slate-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="text-xs">
                        <p class="font-bold text-slate-700 truncate w-24">{{ auth()->user()->name ?? 'Admin' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>


    {{-- ======================================================================
         MAIN CONTENT (AREA TENGAH)
    ====================================================================== --}}
    <main class="flex-1 flex flex-col h-full overflow-hidden relative w-full">

        {{-- Top Bar (Desktop & Mobile) --}}
        <header class="h-16 flex-shrink-0 bg-white/90 backdrop-blur-sm border-b border-slate-200 flex items-center justify-between px-4 lg:px-8 z-20">
            <div class="lg:hidden font-bold text-lg text-slate-800">
                RSIA Admin
            </div>
            <div class="hidden lg:block text-sm text-slate-500">
                Selamat Datang, <span class="font-bold text-slate-800">{{ auth()->user()->name ?? 'Admin' }}</span>
            </div>
        </header>

        {{-- Scrollable Content Area --}}
        {{-- PENTING: pb-24 di mobile agar konten paling bawah tidak ketutup menu --}}
        <div class="flex-1 overflow-y-auto no-scrollbar bg-slate-50 p-4 lg:p-8 pb-28 lg:pb-8 w-full">
            @yield('content')
        </div>

    </main>


    {{-- ======================================================================
         BOTTOM NAVIGATION (KHUSUS MOBILE)
         4 Menu: Dashboard | Laporan | Saran | Logout
    ====================================================================== --}}
    <nav class="lg:hidden fixed bottom-0 left-0 w-full bg-white border-t border-slate-200 shadow-[0_-4px_10px_rgba(0,0,0,0.05)] z-50 h-20 pb-safe">
        <div class="grid grid-cols-4 h-full items-center">
            
            {{-- 1. Dashboard --}}
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center gap-1 h-full w-full active:scale-95 transition-transform {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10h3m10-11l2 2m-2-2v10h-3m-6 0h6"/></svg>
                <span class="text-[10px] font-medium">Home</span>
            </a>

            {{-- 2. Laporan --}}
            <a href="{{ route('complaint.index') }}" class="flex flex-col items-center justify-center gap-1 h-full w-full active:scale-95 transition-transform {{ request()->routeIs('complaint*') ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <span class="text-[10px] font-medium">Laporan</span>
            </a>

            {{-- 3. Saran (Placeholder Route) --}}
            <a href="#" class="flex flex-col items-center justify-center gap-1 h-full w-full active:scale-95 transition-transform {{ request()->routeIs('suggestion*') ? 'text-indigo-600' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <span class="text-[10px] font-medium">Saran</span>
            </a>

            {{-- 4. Logout (Direct Button) --}}
            <form method="POST" action="{{ route('logout') }}" class="h-full w-full">
                @csrf
                <button type="submit" class="flex flex-col items-center justify-center gap-1 h-full w-full text-red-500 hover:bg-red-50 active:scale-95 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="text-[10px] font-medium">Keluar</span>
                </button>
            </form>

        </div>
    </nav>

    @stack('scripts')
</body>
</html>