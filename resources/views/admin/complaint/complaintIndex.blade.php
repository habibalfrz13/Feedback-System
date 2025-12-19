@extends('layouts.app')

@section('content')

{{-- Custom Style --}}
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .custom-scroll::-webkit-scrollbar { width: 4px; }
    .custom-scroll::-webkit-scrollbar-track { background: transparent; }
    .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .fade-in-up { animation: fadeInUp 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

{{-- 
    CONTAINER UTAMA 
    Gunakan 'dvh' (dynamic viewport height) untuk mobile browser agar address bar tidak mengganggu layout.
--}}
<div class="container mx-auto px-2 lg:px-4 py-3 lg:py-4 h-[calc(100vh-5rem)] lg:h-[calc(100vh-8rem)] md:h-[calc(100dvh-6rem)]">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 h-full">

        {{-- 
            LEFT SIDEBAR: LIST COMPLAINTS 
            LOGIC MOBILE: Jika ada $selected, sembunyikan sidebar ini di mobile (hidden), tampilkan di desktop (lg:flex).
            Jika tidak ada $selected, tampilkan (flex).
        --}}
        <div class="{{ $selected ? 'hidden lg:flex' : 'flex' }} lg:col-span-4 flex-col h-full bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden fade-in-up">
            
            {{-- Header Sidebar --}}
            <div class="p-4 border-b border-slate-100 bg-slate-50/50 shrink-0">
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Daftar Laporan
                </h2>
            </div>

            {{-- List Items --}}
            <div class="flex-1 overflow-y-auto custom-scroll p-3 space-y-2">
                @foreach ($complaints as $item)
                <button 
                    onclick="window.location='{{ route('complaint.index', ['selected' => $item->id]) }}'"
                    class="w-full text-left p-3.5 rounded-lg border transition-all duration-200 group relative
                        {{ $selected && $selected->id == $item->id 
                            ? 'bg-blue-50 border-blue-500 shadow-sm ring-1 ring-blue-500/20' 
                            : 'bg-white border-slate-100 hover:border-blue-300 hover:bg-slate-50' }}">
                    
                    <div class="flex justify-between items-start mb-1">
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full 
                            {{ $selected && $selected->id == $item->id ? 'bg-blue-200 text-blue-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $item->kode }}
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">{{ $item->created_at->format('d/m H:i') }}</span>
                    </div>

                    <p class="font-bold text-slate-800 text-sm line-clamp-1 group-hover:text-blue-700">
                        {{ $item->judul }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">
                        {{ Str::limit($item->masalah, 50) }}
                    </p>
                </button>
                @endforeach
            </div>
        </div>


        {{-- 
            RIGHT PANEL: CONTENT 
            LOGIC MOBILE: Jika ada $selected, tampilkan (flex).
            Jika tidak ada, sembunyikan di mobile (hidden), tampilkan di desktop (lg:flex).
        --}}
        <div class="{{ $selected ? 'flex' : 'hidden lg:flex' }} lg:col-span-8 flex-col gap-3 h-full overflow-hidden">
            @if ($selected)
            
                {{-- TOP: DETAIL CARD --}}
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 shrink-0 fade-in-up max-h-[35vh] lg:max-h-[40vh] overflow-y-auto custom-scroll">
                    
                    {{-- Header Detail & BACK BUTTON MOBILE --}}
                    <div class="flex items-start gap-3 mb-3 border-b border-slate-100 pb-3">
                        {{-- Tombol Back Mobile --}}
                        <a href="{{ route('complaint.index') }}" class="lg:hidden p-2 -ml-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>

                        <div class="flex-1">
                            <h1 class="text-base lg:text-lg font-bold text-slate-800 leading-tight">{{ $selected->kode }}</h1>
                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                <span class="text-[10px] text-slate-500 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ $selected->kontak }}
                                </span>
                                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ $selected->status }}</span>
                            </div>
                        </div>
                        <div class="text-right whitespace-nowrap flex flex-col items-end gap-1">
                            <span class="text-[10px] font-semibold text-slate-500 bg-slate-100 px-2 py-1 rounded-lg">
                                {{ $selected->created_at->format('d M') }}
                            </span>

                            {{-- Tombol Proses / Selesai --}}
                            @if($selected->status === 'Baru')
                                <form action="{{ route('complaint.proses', $selected->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="mt-1 text-xs bg-yellow-400 hover:bg-yellow-500 text-white px-2 py-1 rounded transition-colors">
                                        Proses
                                    </button>
                                </form>
                            @elseif($selected->status === 'Diproses')
                                <form action="{{ route('complaint.selesai', $selected->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="mt-1 text-xs bg-green-500 hover:bg-green-600 text-white px-2 py-1 rounded transition-colors">
                                        Selesai
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    {{-- Isi Detail --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                            <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Masalah</p>
                            <p class="text-xs lg:text-sm text-slate-700 leading-relaxed">{{ $selected->masalah }}</p>
                        </div>
                        <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                            <p class="text-[9px] font-bold text-slate-400 uppercase mb-1">Kronologi</p>
                            {{-- Click to expand logic handled by simple CSS or JS if needed, currently scrollable via parent --}}
                            <p class="text-xs lg:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $selected->kronologi }}</p>
                        </div>
                    </div>
                </div>

                {{-- BOTTOM: CHAT AREA --}}
                <div class="flex-1 flex flex-col min-h-0 bg-white rounded-xl shadow-lg border border-slate-200 fade-in-up overflow-hidden">

                    {{-- Chat Header --}}
                    <div class="px-4 py-2 border-b border-slate-100 bg-white flex items-center gap-2 shrink-0 z-10">
                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                        <h2 class="font-semibold text-slate-700 text-xs lg:text-sm">Ruang Diskusi</h2>
                    </div>

                    {{-- Chat List --}}
                    <div class="flex-1 overflow-y-auto custom-scroll bg-slate-50/50" id="chatListWrapper">
                        <div id="chatList" class="p-4 space-y-3">
                            @forelse ($chats as $chat)
                                @php $isAdmin = $chat->sender_type == 'admin'; @endphp
                                <div id="chat-{{ $chat->id }}" class="flex w-full {{ $isAdmin ? 'justify-end' : 'justify-start' }} group">
                                    <div class="flex {{ $isAdmin ? 'flex-row-reverse' : 'flex-row' }} items-end gap-2 max-w-[90%] lg:max-w-[75%]">
                                        {{-- Avatar --}}
                                        <div class="flex-shrink-0 h-6 w-6 lg:h-7 lg:w-7 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow-sm mb-1
                                            {{ $isAdmin ? 'bg-gradient-to-br from-indigo-500 to-purple-600' : 'bg-slate-400' }}">
                                            {{ $isAdmin ? 'A' : 'U' }}
                                        </div>
                                        {{-- Bubble --}}
                                        <div class="flex flex-col {{ $isAdmin ? 'items-end' : 'items-start' }}">
                                            <div class="px-3 py-2 lg:px-4 lg:py-2.5 text-xs lg:text-sm shadow-sm leading-relaxed relative break-words
                                                {{ $isAdmin 
                                                    ? 'bg-indigo-600 text-white rounded-2xl rounded-tr-none' 
                                                    : 'bg-white text-slate-700 border border-slate-200 rounded-2xl rounded-tl-none' 
                                                }}">
                                                {{ $chat->message }}
                                            </div>
                                            <span class="text-[9px] text-slate-400 mt-1 px-1 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                                                {{ $chat->created_at->format('H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="flex flex-col items-center justify-center h-full min-h-[150px] text-slate-400 gap-2 opacity-60">
                                    <p class="text-xs">Belum ada percakapan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Input Area --}}
                    <div class="p-2 lg:p-3 bg-white border-t border-slate-100 shrink-0">
                        <form id="chatForm" method="POST" action="{{ route('chat.send') }}" class="relative flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="complaint_id" value="{{ $selected->id }}">
                            <input type="text" name="message" id="chatInput"
                                class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-sm rounded-full pl-4 pr-10 py-2.5 lg:py-3
                                focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all shadow-inner"
                                placeholder="Ketik pesan..." required autocomplete="off">
                            <button type="submit" class="absolute right-1 p-1.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full shadow-md transition-all flex items-center justify-center h-8 w-8 lg:h-9 lg:w-9">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 lg:h-5 lg:w-5 rotate-90 translate-x-[1px]" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/>
                                </svg>
                            </button>
                        </form>
                    </div>

                </div>

            @else
                {{-- EMPTY STATE MOBILE: Hidden on mobile if no select, visible only desktop --}}
                <div class="hidden lg:flex h-full flex-col items-center justify-center text-slate-400 bg-slate-50/50 rounded-xl border-2 border-dashed border-slate-200">
                    <div class="bg-slate-100 p-4 rounded-full mb-3">
                        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <p class="font-medium text-slate-500">Pilih laporan di kiri</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Script Javascript-nya SAMA PERSIS dengan sebelumnya, tidak perlu diubah --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatWrapper = document.getElementById('chatListWrapper'); 
        const chatList = document.getElementById('chatList');
        const chatForm = document.getElementById('chatForm');
        const chatInput = document.getElementById('chatInput');
        const complaintId = '{{ $selected?->id ?? "" }}';
    
        function scrollToBottom() {
            if(chatWrapper) {
                chatWrapper.scrollTo({ top: chatWrapper.scrollHeight, behavior: 'smooth' });
            }
        }
    
        scrollToBottom();
    
        function createBubbleHTML(id, message, time, type) {
            const isAdmin = type === 'admin';
            const align = isAdmin ? 'justify-end' : 'justify-start';
            const flexDir = isAdmin ? 'flex-row-reverse' : 'flex-row';
            const bubbleColor = isAdmin ? 'bg-indigo-600 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-200 rounded-tl-none';
            const avatarColor = isAdmin ? 'bg-gradient-to-br from-indigo-500 to-purple-600' : 'bg-slate-400';
            const initial = isAdmin ? 'A' : 'U';
    
            return `
                <div id="chat-${id}" class="flex w-full ${align} group fade-in-up">
                    <div class="flex ${flexDir} items-end gap-2 max-w-[90%] lg:max-w-[75%]">
                        <div class="flex-shrink-0 h-6 w-6 lg:h-7 lg:w-7 rounded-full flex items-center justify-center text-[10px] font-bold text-white shadow-sm mb-1 ${avatarColor}">
                            ${initial}
                        </div>
                        <div class="flex flex-col ${isAdmin ? 'items-end' : 'items-start'}">
                            <div class="px-3 py-2 lg:px-4 lg:py-2.5 text-xs lg:text-sm shadow-sm leading-relaxed relative rounded-2xl break-words ${bubbleColor}">
                                ${message}
                            </div>
                            <span class="text-[9px] text-slate-400 mt-1 px-1 opacity-100 lg:opacity-0 lg:group-hover:opacity-100 transition-opacity">
                                ${time}
                            </span>
                        </div>
                    </div>
                </div>
            `;
        }
    
        if(chatForm && complaintId) {
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const message = chatInput.value.trim();
                if(!message) return;
    
                const btn = chatForm.querySelector('button');
                const originalIcon = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>';
    
                try {
                    const formData = new FormData(chatForm);
                    const res = await fetch(chatForm.action, {
                        method: "POST",
                        body: formData,
                        headers: { "X-Requested-With": "XMLHttpRequest" }
                    });
                    
                    if(!res.ok) throw new Error('Network response was not ok');
                    const data = await res.json();
    
                    const bubble = createBubbleHTML(data.id, data.message, data.time, 'admin');
                    chatList.insertAdjacentHTML('beforeend', bubble);
                    chatInput.value = "";
                    setTimeout(scrollToBottom, 100); 
    
                } catch (err) {
                    console.error(err);
                    alert('Gagal mengirim pesan.');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalIcon;
                    chatInput.focus();
                }
            });
        }
    
        if(complaintId) {
            setInterval(async () => {
                try {
                    const res = await fetch(`/admin/complaint/latest-chats/${complaintId}`, { headers: { "X-Requested-With": "XMLHttpRequest" } });
                    if(!res.ok) return;
                    const chats = await res.json();
                    let hasNewChat = false;
                    chats.forEach(chat => {
                        if(!document.getElementById(`chat-${chat.id}`)){
                            const timeString = new Date(chat.created_at).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'});
                            const bubble = createBubbleHTML(chat.id, chat.message, timeString, chat.sender_type);
                            chatList.insertAdjacentHTML('beforeend', bubble);
                            hasNewChat = true;
                        }
                    });
                    if(hasNewChat) { setTimeout(scrollToBottom, 100); }
                } catch(err) { console.error("Polling silent error:", err); }
            }, 3000); 
        }
    });
</script>
@endpush