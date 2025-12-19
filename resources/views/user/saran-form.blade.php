<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Saran – RSIA ANDINI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        primary: '#4F46E5', // Indigo modern
                        secondary: '#10B981', // Emerald soft
                    }
                }
            }
        }
    </script>
    <style>
        /* Animasi masuk yang halus */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter {
            animation: fadeInUp 0.6s ease-out forwards;
        }
        /* Menghilangkan outline standar browser */
        *:focus-visible { outline: none; }
    </style>
</head>

<body class="bg-slate-50 min-h-screen relative flex items-center justify-center py-12 px-4 overflow-x-hidden selection:bg-indigo-100 selection:text-indigo-700">

    <div class="fixed top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-blue-200/40 rounded-full blur-3xl mix-blend-multiply animate-pulse"></div>
        <div class="absolute top-[20%] right-[-5%] w-72 h-72 bg-purple-200/40 rounded-full blur-3xl mix-blend-multiply"></div>
        <div class="absolute bottom-[-10%] left-[20%] w-80 h-80 bg-teal-200/40 rounded-full blur-3xl mix-blend-multiply"></div>
    </div>

    <div class="w-full max-w-2xl animate-enter">
        
        <div class="text-center mb-10">
            <span class="inline-block py-1 px-3 rounded-full bg-white border border-slate-200 shadow-sm text-xs font-semibold text-slate-500 tracking-wider mb-4 uppercase">
                RSIA ANDINI Feedback
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-800 mb-3 tracking-tight">Kami Mendengarkan</h1>
            <p class="text-slate-500 text-lg font-light">Kenyamanan Anda adalah prioritas utama kami.</p>
        </div>

        <div class="bg-white/70 backdrop-blur-xl border border-white/50 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 md:p-10 relative overflow-hidden">
            
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 via-indigo-500 to-purple-500"></div>

            @if ($errors->any())
                <div class="mb-8 p-4 bg-red-50/80 border border-red-100 rounded-2xl flex items-start gap-3 text-red-600">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div class="text-sm">
                        <p class="font-semibold">Ups, ada yang perlu diperbaiki:</p>
                        <ul class="list-disc list-inside mt-1 opacity-80">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form action="{{ route('saran.store') }}" method="POST" class="space-y-8">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="group">
                        <label class="block text-sm font-medium text-slate-700 mb-2 ml-1">Kategori</label>
                        <div class="relative transition-all duration-300 transform group-hover:-translate-y-1">
                            <select name="kategori" class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 block p-4 pr-10 appearance-none shadow-sm cursor-pointer hover:border-indigo-300 transition-colors">
                                <option value="" disabled selected>Pilih Topik...</option>
                                @foreach($kategori as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="group">
                        <label class="block text-sm font-medium text-slate-700 mb-2 ml-1">Unit Terkait</label>
                        <div class="relative transition-all duration-300 transform group-hover:-translate-y-1">
                            <select name="unit_bagian" class="w-full bg-white border border-slate-200 text-slate-800 text-sm rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:border-indigo-400 block p-4 pr-10 appearance-none shadow-sm cursor-pointer hover:border-indigo-300 transition-colors">
                                <option value="" disabled selected>Lokasi Kejadian...</option>
                                @foreach($unit as $item)
                                    <option value="{{ $item }}">{{ $item }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-3 ml-1">Tingkat Urgensi</label>
                    <div class="grid grid-cols-3 gap-4">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="kepentingan" value="rendah" class="peer sr-only">
                            <div class="h-full p-3 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 peer-checked:border-teal-500 peer-checked:bg-teal-50 transition-all duration-200 flex flex-col items-center justify-center gap-1 text-center shadow-sm">
                                <div class="w-2 h-2 rounded-full bg-teal-300 group-hover:scale-125 transition-transform duration-300 peer-checked:bg-teal-500"></div>
                                <span class="text-sm font-medium text-slate-500 peer-checked:text-teal-700">Normal</span>
                            </div>
                        </label>
                        
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="kepentingan" value="sedang" class="peer sr-only" checked>
                            <div class="h-full p-3 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all duration-200 flex flex-col items-center justify-center gap-1 text-center shadow-sm">
                                <div class="w-2 h-2 rounded-full bg-blue-300 group-hover:scale-125 transition-transform duration-300 peer-checked:bg-blue-500"></div>
                                <span class="text-sm font-medium text-slate-500 peer-checked:text-blue-700">Penting</span>
                            </div>
                        </label>

                        <label class="relative cursor-pointer group">
                            <input type="radio" name="kepentingan" value="tinggi" class="peer sr-only">
                            <div class="h-full p-3 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 peer-checked:border-rose-500 peer-checked:bg-rose-50 transition-all duration-200 flex flex-col items-center justify-center gap-1 text-center shadow-sm">
                                <div class="w-2 h-2 rounded-full bg-rose-300 group-hover:scale-125 transition-transform duration-300 peer-checked:bg-rose-500"></div>
                                <span class="text-sm font-medium text-slate-500 peer-checked:text-rose-700">Darurat</span>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="group">
                    <label class="block text-sm font-medium text-slate-700 mb-2 ml-1">Detail Masukan</label>
                    <div class="relative">
                        <textarea name="isi_saran" rows="5" 
                            class="w-full bg-slate-50 border-0 text-slate-800 text-base rounded-2xl focus:ring-4 focus:ring-indigo-100 focus:bg-white block p-5 transition-all duration-300 placeholder-slate-400 resize-none shadow-inner"
                            placeholder="Silakan tuliskan pengalaman, saran, atau keluhan Anda secara detail di sini..."></textarea>
                        
                        <div class="absolute bottom-3 right-3 opacity-20 pointer-events-none">
                            <svg class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full relative overflow-hidden group bg-slate-900 rounded-2xl p-4 shadow-lg shadow-indigo-500/20 transition-all duration-300 hover:shadow-indigo-500/40 hover:-translate-y-1">
                        <div class="absolute inset-0 w-0 bg-gradient-to-r from-indigo-600 to-blue-600 transition-all duration-[250ms] ease-out group-hover:w-full opacity-100"></div>
                        <span class="relative flex items-center justify-center gap-2 text-white font-semibold tracking-wide">
                            Kirim Masukan
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </span>
                    </button>
                </div>

            </form>
        </div>

        <div class="text-center mt-8 text-slate-400 text-sm font-light">
            &copy; {{ date('Y') }} RSIA ANDINI. Melayani dengan Hati.
        </div>
    </div>

</body>
</html>