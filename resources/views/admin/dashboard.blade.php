@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">
    
    {{-- Page Title --}}
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Dashboard Overview</h1>
        <p class="text-slate-500 text-sm mt-1">Ringkasan aktivitas laporan dan saran terkini.</p>
    </div>

    {{-- ROW 1 - WIDGETS --}}
    {{-- Responsif: 1 kolom di HP, 3 kolom di Tablet/Desktop --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        {{-- Widget 1: Complaints --}}
        <div class="relative overflow-hidden bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    {{-- Label text-sm --}}
                    <p class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Total Masuk</p>
                    {{-- Angka text-4xl --}}
                    <h2 class="text-4xl font-extrabold text-slate-800 group-hover:text-indigo-600 transition-colors">
                        {{ $total_complaints }}
                    </h2>
                </div>
                {{-- Icon Container w-16 h-16 --}}
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                    {{-- SVG h-8 w-8 --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
            {{-- Background Decoration --}}
            <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-indigo-50 rounded-full blur-2xl opacity-0 group-hover:opacity-70 transition-opacity"></div>
        </div>

        {{-- 2. KELUHAN DIPROSES (Sedang Berjalan) --}}
        <div class="relative overflow-hidden bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Sedang Diproses</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 group-hover:text-amber-500 transition-colors">
                        {{ $processed_complaints }}
                    </h2>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center group-hover:scale-110 group-hover:-rotate-12 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- 3. KELUHAN SELESAI (Sukses) --}}
        <div class="relative overflow-hidden bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Selesai / Ditangani</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 group-hover:text-emerald-600 transition-colors">
                        {{ $completed_complaints }}
                    </h2>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        {{-- Widget 2: Suggestions --}}
        <div class="relative overflow-hidden bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Kotak Saran</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 group-hover:text-blue-600 transition-colors">
                        {{ $total_suggestions }}
                    </h2>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden bg-white p-8 rounded-3xl border border-red-100 shadow-sm hover:shadow-lg hover:shadow-red-100 transition-all duration-300 group">
            {{-- Pulse Effect disesuaikan posisinya --}}
            <div class="absolute top-6 right-6 h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
            </div>

            <div class="flex items-center justify-between relative z-10">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Prioritas Urgent</p>
                    <h2 class="text-4xl font-extrabold text-slate-800 group-hover:text-red-600 transition-colors">
                        {{ $urgent }}
                    </h2>
                </div>
                <div class="w-16 h-16 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
            </div>
            {{-- Text alert sedikit diperbesar --}}
            <div class="mt-3 text-xs text-red-400 font-medium flex items-center gap-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"/></svg>
                Butuh penanganan segera
            </div>
        </div>

        {{-- Widget Keluhan Diproses (medium) --}}
        <div class="relative overflow-hidden bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-lg transition-all duration-300 group">
        <div class="flex items-center justify-between relative z-10">
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-slate-400 mb-2">Prioritas Medium</p>
                <h2 class="text-4xl font-extrabold text-slate-800 group-hover:text-orange-500 transition-colors">
                    {{ $medium }}
                </h2>
            </div>
            <div class="w-16 h-16 rounded-2xl bg-orange-50 text-orange-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                </svg>
            </div>
        </div>
        <div class="mt-3 text-xs text-orange-400 font-medium flex items-center gap-1">
            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"/></svg>
            Perlu dipantau berkala
        </div>
    </div>


        

    </div>

    {{-- ROW 2 - DATA LIST --}}
    {{-- Responsif: 1 kolom di HP, 2 kolom di Desktop Besar --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Latest Complaints --}}
        <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden flex flex-col h-full">
            <div class="p-5 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    Keluhan Terbaru
                </h3>
                {{-- Opsi: Tambahkan Link View All --}}
                <a href="{{ route('complaint.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Semua</a>
            </div>

            <div class="p-0">
                @forelse ($latest_complaints as $c)
                    <div class="p-5 border-b border-slate-50 last:border-0 hover:bg-slate-50 transition-colors group cursor-default">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-xs font-mono text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">
                                #{{ $c->id ?? 'ID' }}
                            </span>
                            <span class="text-xs text-slate-400 group-hover:text-slate-600">
                                {{ $c->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="text-slate-700 font-medium text-sm line-clamp-2 leading-relaxed">
                            {{ $c->masalah }}
                        </p>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        </div>
                        <p class="text-slate-500 text-sm">Belum ada data keluhan.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Latest Suggestions --}}
        <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden flex flex-col h-full">
            <div class="p-5 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Saran Masuk
                </h3>
                <a href="#" class="text-xs font-semibold text-blue-600 hover:text-blue-700">Lihat Semua</a>
            </div>

            <div class="p-0">
                @forelse ($latest_suggestions as $s)
                    <div class="p-5 border-b border-slate-50 last:border-0 hover:bg-slate-50 transition-colors group cursor-default">
                        <div class="flex justify-between items-start mb-1">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-300"></span>
                                <span class="text-xs font-bold text-slate-500">User</span>
                            </div>
                            <span class="text-xs text-slate-400 group-hover:text-slate-600">
                                {{ $s->created_at->diffForHumans() }}
                            </span>
                        </div>
                        <p class="text-slate-700 font-medium text-sm mt-1 italic line-clamp-2">
                            "{{ $s->isi_saran }}"
                        </p>
                    </div>
                @empty
                    <div class="p-8 text-center">
                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-slate-100 mb-3 text-slate-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                        </div>
                        <p class="text-slate-500 text-sm">Belum ada saran masuk.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection