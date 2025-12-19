<div class="px-6 pt-6"> 
    <div class="w-full bg-white shadow-lg rounded-2xl h-20 flex items-center justify-between px-8 border border-gray-100">

        {{-- LEFT: Page Title --}}
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-2xl bg-indigo-100 flex items-center justify-center shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="h-7 w-7 text-indigo-600" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                </svg>
            </div>

            <h2 class="text-2xl font-semibold text-gray-800">
                {{ $title ?? 'Dashboard' }}
            </h2>
        </div>

        {{-- RIGHT: Notification + Profile --}}
        <div class="flex items-center gap-6">

            {{-- Notification --}}
            <button class="relative">
                <div class="h-11 w-11 rounded-2xl bg-gray-100 flex items-center justify-center hover:bg-gray-200 transition shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         class="h-5 w-5 text-gray-700" 
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>

                {{-- Red Dot --}}
                <span class="absolute top-1.5 right-1.5 h-3.5 w-3.5 bg-red-500 border-2 border-white rounded-full"></span>
            </button>

            {{-- Profile --}}
            <div class="flex items-center gap-3">
                <div class="h-11 w-11 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold shadow">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="flex flex-col leading-tight">
                    <span class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</span>
                    <span class="text-xs text-gray-500">Admin</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-600 text-xs hover:underline">Logout</button>
                </form>
            </div>

        </div>

    </div>
</div>
