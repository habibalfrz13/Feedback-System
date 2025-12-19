<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Keluhan – RSIA ANDINI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom Scrollbar for Chat */
        .chat-scroll::-webkit-scrollbar { width: 6px; }
        .chat-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .chat-scroll::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
        .chat-scroll::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        #copyBtn {
            touch-action: manipulation;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-blue-600 text-white p-2 rounded-lg font-bold">RA</div>
                <h1 class="text-xl font-bold text-gray-800 hidden md:block">RSIA ANDINI - Layanan Pengaduan</h1>
                <h1 class="text-xl font-bold text-gray-800 md:hidden">Detail Keluhan</h1>
            </div>
            <a href="{{ url('/') }}" class="text-sm font-medium text-gray-500 hover:text-blue-600 flex items-center gap-1 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </header>
    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <main class="flex-grow container mx-auto px-4 py-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start h-full">

            <div class="lg:col-span-5 flex flex-col gap-4">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex flex-col gap-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Kode Laporan</p>
                                <div class="flex items-center gap-2 relative">
                                    <span id="kodeLaporan" class="text-2xl font-mono font-bold text-gray-900 tracking-tight" data-kode="{{ $complaint->kode }}">{{ $complaint->kode }}</span>
                                    <button id="copyBtn"
                                            class="text-gray-400 hover:text-blue-600 transition p-2 rounded-md hover:bg-blue-50 active:bg-blue-100 focus:outline-none"
                                            title="Salin Kode">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </button>
                                    <div id="copyToast" class="fixed bottom-10 left-1/2 -translate-x-1/2 bg-gray-800 text-white text-xs py-1 px-2 rounded opacity-0 transition-opacity pointer-events-none">
                                        Disalin!
                                    </div>
                                </div>
                                    <p class="text-[11px] text-orange-600 mt-1"> Mohon salin kode laporan ini. Kode tidak dapat ditampilkan ulang setelah halaman ditutup.</p>
                                </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500 font-semibold uppercase tracking-wider mb-1">Status</p>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium border
                                    @if($complaint->status == 'Baru') bg-yellow-50 text-yellow-700 border-yellow-200
                                    @elseif($complaint->status == 'Diproses') bg-blue-50 text-blue-700 border-blue-200
                                    @elseif($complaint->status == 'Selesai') bg-green-50 text-green-700 border-green-200
                                    @endif">
                                    <span class="w-2 h-2 mr-2 rounded-full 
                                        @if($complaint->status == 'Baru') bg-yellow-500
                                        @elseif($complaint->status == 'Diproses') bg-blue-500
                                        @elseif($complaint->status == 'Selesai') bg-green-500
                                        @endif"></span>
                                    {{ ucfirst($complaint->status) }}
                                </span>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div class="space-y-5">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Permasalahan</h3>
                                <p class="text-gray-900 font-medium leading-relaxed">{{ $complaint->masalah }}</p>
                            </div>

                            @if($complaint->bagian)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 mb-1">Bagian Terkait</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($complaint->bagian as $bag)
                                        <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-medium border border-gray-200">{{ $bag }}</span>
                                    @endforeach
                                </div>
                            </div>
                            @endif

                            @if($complaint->kronologi)
                            <div class="bg-slate-50 p-4 rounded-lg border border-slate-100">
                                <h3 class="text-sm font-medium text-gray-500 mb-2">Kronologi Kejadian</h3>
                                <p class="text-gray-700 text-sm leading-relaxed whitespace-pre-line">{{ $complaint->kronologi }}</p>
                            </div>
                            @endif

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @if($complaint->harapan)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 mb-1">Harapan</h3>
                                    <p class="text-gray-800 text-sm">{{ $complaint->harapan }}</p>
                                </div>
                                @endif

                                @if($complaint->kontak)
                                <div>
                                    <h3 class="text-sm font-medium text-gray-500 mb-1">Kontak Pelapor</h3>
                                    <p class="text-gray-800 text-sm flex items-center gap-1">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $complaint->kontak }}
                                    </p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col h-[600px] sticky top-24">
                <div class="bg-white rounded-xl shadow-lg border border-gray-200 flex flex-col h-full overflow-hidden">

                    <!-- Header -->
                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                        <div>
                            <h2 class="font-bold text-gray-800">Ruang Diskusi</h2>
                            <p class="text-xs text-gray-500">Respon resmi dari Admin RSIA ANDINI</p>
                        </div>
                        <div class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></div>
                    </div>

                    <!-- CHAT SCROLL AREA -->
                    <div id="chatWrapper" class="flex-grow overflow-y-auto p-6 space-y-4 bg-white">
                        <div class="flex justify-center my-4">
                            <span class="bg-gray-100 text-gray-500 text-xs px-3 py-1 rounded-full border border-gray-200">
                                Laporan dibuat pada {{ $complaint->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        @if($chats && count($chats) > 0)
                            @foreach($chats as $chat)
                                <div class="flex w-full {{ $chat->sender_type == 'admin' ? 'justify-start' : 'justify-end' }}">
                                    <div class="flex flex-col max-w-[80%] {{ $chat->sender_type == 'admin' ? 'items-start' : 'items-end' }}">
                                        <span class="text-[10px] text-gray-400 mb-1 px-1">
                                            {{ $chat->sender_type == 'admin' ? 'Admin Support' : 'Anda' }}
                                        </span>
                                        <div class="px-4 py-3 shadow-sm text-sm leading-relaxed break-words relative
                                            {{ $chat->sender_type == 'admin' ? 'bg-white border border-gray-200 text-gray-800 rounded-2xl rounded-tl-none' : 'bg-blue-600 text-white rounded-2xl rounded-tr-none' }}">
                                            {{ $chat->message }}
                                        </div>
                                        <span class="text-[10px] text-gray-400 mt-1 px-1">
                                            {{ $chat->created_at->format('H:i') }} • {{ $chat->created_at->format('d/m') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div id="emptyState" class="text-center py-10 flex flex-col items-center justify-center opacity-50">
                                <svg class="w-16 h-16 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <p class="text-gray-500 text-sm">
                                    Belum ada balasan.<br>Mohon menunggu respon admin.
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- INPUT AREA -->
                    @php
                        $hasAdminChat = $complaint->chats->where('sender_type', 'admin')->count() > 0;
                        $canReply = $complaint->status !== 'Selesai' && $hasAdminChat;
                    @endphp

                    <div class="p-4 bg-gray-50 border-t border-gray-200">

                        @if($complaint->status === 'Selesai')
                            <div class="bg-gray-100 border border-gray-300 rounded-lg p-3 text-center mb-3">
                                <p class="text-xs text-gray-700">
                                    Laporan ini sudah selesai, percakapan tidak dapat dilanjutkan.
                                </p>
                            </div>
                        @elseif(!$hasAdminChat)
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-center mb-3">
                                <p class="text-xs text-yellow-700">
                                    <span class="font-bold">Menunggu Respon:</span> Anda dapat membalas setelah Admin menanggapi laporan ini.
                                </p>
                            </div>
                        @endif

                        <form id="userChatForm" action="{{ route('complaint.reply', Crypt::encrypt($complaint->id)) }}" method="POST" class="flex gap-3 items-center">
                            @csrf
                            <input 
                                id="userChatInput"
                                type="text" 
                                name="message" 
                                placeholder="Tulis balasan..." 
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500"
                                @disabled(!$canReply)
                                autocomplete="off"
                                required
                            >

                            <button type="submit"
                                class="bg-blue-600 text-white p-3 rounded-xl hover:bg-blue-700 transition shadow-md disabled:bg-gray-300 disabled:cursor-not-allowed flex-shrink-0"
                                @disabled(!$canReply)>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform rotate-90" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 text-center py-6 mt-auto">
        <p class="text-gray-500 text-sm">&copy; {{ date('Y') }} RSIA ANDINI. <span class="hidden sm:inline">|</span> <br class="sm:hidden"> Developed by Team IT RSIA ANDINI.</p>
    </footer>


    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ============================ COPY KODE LAPORAN ============================ */
            const copyBtn = document.getElementById('copyBtn'); 
            const kodeElem = document.getElementById('kodeLaporan'); 
            const toast = document.getElementById('copyToast'); 
            if (copyBtn && kodeElem) { 
                copyBtn.addEventListener('click', () => {
                const textToCopy = kodeElem.textContent.trim();

                // buat textarea sementara
                const tempInput = document.createElement('textarea');
                tempInput.value = textToCopy;
                document.body.appendChild(tempInput);
                tempInput.select();
                tempInput.setSelectionRange(0, 99999); // buat mobile

                try {
                    document.execCommand('copy'); // fallback ke execCommand
                    toast.classList.replace('opacity-0', 'opacity-100'); 
                    setTimeout(() => { 
                        toast.classList.replace('opacity-100', 'opacity-0'); 
                    }, 2000);
                } catch (err) {
                    console.error('Gagal menyalin:', err);
                }

                document.body.removeChild(tempInput);

                // reset focus tombol
                copyBtn.blur();
            });
            } 

            /* ============================ AUTO SCROLL CHAT (Selalu ke bawah) ============================ */
            const chatWrapper = document.getElementById('chatWrapper'); 
            if (chatWrapper) { 
                setTimeout(() => { 
                    chatWrapper.scrollTop = chatWrapper.scrollHeight; 
                }, 150); 
            }

            /* ============================ AJAX SUBMIT CHAT USER ============================ */
            const form = document.getElementById('userChatForm');
            const input = document.getElementById('userChatInput');

            if(form && input && chatWrapper){
                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    const message = input.value.trim();
                    if(message === "") return;

                    const formData = new FormData(form);

                    try {
                        const res = await fetch(form.action, {
                            method: 'POST',
                            body: formData,
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });

                        const data = await res.json();

                        if(data.error){
                            console.error("Error:", data.error);
                            return;
                        }

                        // Bikin bubble baru
                        const bubble = `
                            <div class="flex w-full justify-end fade-in"> <!-- penting fade-in -->
                                <div class="flex flex-col max-w-[80%] items-end">
                                    <span class="text-[10px] text-gray-400 mb-1 px-1">Anda</span>
                                    <div class="px-4 py-3 shadow-sm text-sm leading-relaxed break-words relative
                                        bg-blue-600 text-white rounded-2xl rounded-tr-none">
                                        ${data.message}
                                    </div>
                                    <span class="text-[10px] text-gray-400 mt-1 px-1">${data.time}</span>
                                </div>
                            </div>
                        `;
                        chatWrapper.insertAdjacentHTML('beforeend', bubble);

                        // reset input & scroll ke bawah
                        input.value = "";
                        chatWrapper.scrollTop = chatWrapper.scrollHeight;

                    } catch(err){
                        console.error("Gagal mengirim chat:", err);
                    }
                });
            }

        });
    </script>
</body>
</html>