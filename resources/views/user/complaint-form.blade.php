<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pengaduan – RSIA ANDINI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Style untuk menyembunyikan checkbox asli tapi tetap berfungsi */
        .peer:checked ~ .custom-checkbox {
            border-color: #e11d48; /* rose-600 */
            background-color: #fff1f2; /* rose-50 */
            color: #e11d48;
        }
        .peer:checked ~ .custom-checkbox svg {
            color: #e11d48;
        }
    </style>
</head>

<body class="bg-slate-50 min-h-screen flex flex-col font-sans text-slate-600">

    <section class="bg-white border-b border-gray-200 pt-10 pb-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-rose-50 to-blue-50 opacity-50"></div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-rose-100 text-rose-700 text-sm font-semibold mb-6">
                <i data-lucide="heart-handshake" class="w-4 h-4"></i>
                Layanan Peduli Pasien
            </div>
            <h1 class="text-3xl md:text-5xl font-bold text-gray-900 mb-4 tracking-tight">Kami Mendengar Anda</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Kenyamanan Anda adalah prioritas kami. Mohon sampaikan kendala yang Anda alami agar kami dapat segera melakukan perbaikan.
            </p>
        </div>
    </section>

    <section class="flex-grow -mt-12 px-4 pb-20 relative z-20">
        <div class="container mx-auto max-w-3xl">

            <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100 overflow-hidden">
                <div class="h-1.5 w-full bg-gray-100">
                    <div class="h-full bg-rose-500 w-1/4 rounded-r-full"></div>
                </div>

                <div class="p-8 md:p-10">
                    <form action="{{ route('complaint.store') }}" method="POST" class="space-y-10">
                        @csrf

                        <div>
                            <label class="block text-gray-900 font-bold text-lg mb-1">
                                Apa kendala yang Anda alami? <span class="text-rose-500">*</span>
                            </label>
                            <p class="text-sm text-gray-500 mb-4">Ceritakan keluhan Anda secara singkat dan jelas.</p>
                            <div class="relative">
                                <textarea name="masalah" rows="3" required
                                    class="w-full p-4 pl-12 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:bg-white focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition resize-none placeholder-gray-400"
                                    placeholder="Contoh: Pelayanan lambat saat antri obat..."></textarea>
                                <div class="absolute top-4 left-4 text-gray-400">
                                    <i data-lucide="message-square-warning" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-900 font-bold text-lg mb-1">
                                Di bagian mana hal ini terjadi? <span class="text-rose-500">*</span>
                            </label>
                            <p class="text-sm text-gray-500 mb-4">Anda boleh memilih lebih dari satu.</p>
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="bagian[]" value="Pendaftaran" class="peer sr-only">
                                    <div class="custom-checkbox p-4 rounded-xl border border-gray-200 bg-white hover:border-rose-300 hover:bg-rose-50/50 transition flex flex-col items-center justify-center text-center gap-2 h-full">
                                        <i data-lucide="clipboard-list" class="w-6 h-6 text-gray-400 group-hover:text-rose-500 transition"></i>
                                        <span class="text-sm font-medium text-gray-700">Pendaftaran</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="bagian[]" value="Perawat / Bidan" class="peer sr-only">
                                    <div class="custom-checkbox p-4 rounded-xl border border-gray-200 bg-white hover:border-rose-300 hover:bg-rose-50/50 transition flex flex-col items-center justify-center text-center gap-2 h-full">
                                        <i data-lucide="stethoscope" class="w-6 h-6 text-gray-400 group-hover:text-rose-500 transition"></i>
                                        <span class="text-sm font-medium text-gray-700">Medis (Perawat/Bidan)</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="bagian[]" value="Dokter" class="peer sr-only">
                                    <div class="custom-checkbox p-4 rounded-xl border border-gray-200 bg-white hover:border-rose-300 hover:bg-rose-50/50 transition flex flex-col items-center justify-center text-center gap-2 h-full">
                                        <i data-lucide="user-check" class="w-6 h-6 text-gray-400 group-hover:text-rose-500 transition"></i>
                                        <span class="text-sm font-medium text-gray-700">Dokter Spesialis</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="bagian[]" value="Kasir" class="peer sr-only">
                                    <div class="custom-checkbox p-4 rounded-xl border border-gray-200 bg-white hover:border-rose-300 hover:bg-rose-50/50 transition flex flex-col items-center justify-center text-center gap-2 h-full">
                                        <i data-lucide="banknote" class="w-6 h-6 text-gray-400 group-hover:text-rose-500 transition"></i>
                                        <span class="text-sm font-medium text-gray-700">Kasir / Administrasi</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="bagian[]" value="Fasilitas & Sarana" class="peer sr-only">
                                    <div class="custom-checkbox p-4 rounded-xl border border-gray-200 bg-white hover:border-rose-300 hover:bg-rose-50/50 transition flex flex-col items-center justify-center text-center gap-2 h-full">
                                        <i data-lucide="building-2" class="w-6 h-6 text-gray-400 group-hover:text-rose-500 transition"></i>
                                        <span class="text-sm font-medium text-gray-700">Fasilitas RS</span>
                                    </div>
                                </label>

                                <label class="cursor-pointer relative group">
                                    <input type="checkbox" name="bagian[]" value="Lainnya" class="peer sr-only">
                                    <div class="custom-checkbox p-4 rounded-xl border border-gray-200 bg-white hover:border-rose-300 hover:bg-rose-50/50 transition flex flex-col items-center justify-center text-center gap-2 h-full">
                                        <i data-lucide="more-horizontal" class="w-6 h-6 text-gray-400 group-hover:text-rose-500 transition"></i>
                                        <span class="text-sm font-medium text-gray-700">Lainnya</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-900 font-bold text-lg mb-1">
                                Kronologi Kejadian
                            </label>
                            <p class="text-sm text-gray-500 mb-4">Jelaskan urutan kejadian agar kami bisa menelusuri masalah ini.</p>
                            <div class="relative">
                                <textarea name="kronologi" rows="5"
                                    class="w-full p-4 pl-12 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:bg-white focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition resize-none placeholder-gray-400"
                                    placeholder="Ceritakan detail kejadian: Waktu, Tempat, Nama Petugas (jika tahu)..."></textarea>
                                <div class="absolute top-4 left-4 text-gray-400">
                                    <i data-lucide="history" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-gray-900 font-bold text-lg mb-1">
                                Harapan Anda
                            </label>
                            <div class="relative">
                                <textarea name="harapan" rows="2"
                                    class="w-full p-4 pl-12 rounded-xl bg-gray-50 border border-gray-200 text-gray-900 focus:bg-white focus:ring-2 focus:ring-rose-500 focus:border-rose-500 transition resize-none placeholder-gray-400"
                                    placeholder="Apa solusi yang Anda harapkan dari kami?"></textarea>
                                <div class="absolute top-4 left-4 text-gray-400">
                                    <i data-lucide="lightbulb" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>

                        <hr class="border-gray-100">

                        <div class="bg-blue-50 border border-blue-100 p-6 rounded-xl flex flex-col md:flex-row gap-6 items-start">
                            <div class="flex-shrink-0 bg-blue-100 p-2 rounded-full text-blue-600">
                                <i data-lucide="phone-call" class="w-6 h-6"></i>
                            </div>
                            <div class="flex-grow w-full">
                                <label class="block text-gray-900 font-bold text-base mb-1">
                                    Kontak yang bisa dihubungi (Opsional)
                                </label>
                                <p class="text-xs text-blue-600/80 mb-3">Isi jika Anda bersedia dihubungi oleh manajemen untuk tindak lanjut penyelesaian.</p>
                                <input type="text" name="kontak" placeholder="Nomor WhatsApp / Telepon"
                                    class="w-full px-4 py-3 rounded-lg border border-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-400 transition placeholder-gray-400 text-gray-800">
                            </div>
                        </div>

                        <button type="submit"
                            class="group w-full bg-gray-900 hover:bg-gray-800 text-white py-4 px-6 rounded-xl font-bold text-lg shadow-lg hover:shadow-xl hover:-translate-y-1 transition duration-200 flex items-center justify-center gap-3">
                            <span>Kirim Laporan Saya</span>
                            <i data-lucide="send" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </button>

                    </form>
                </div>
            </div>

            <div class="text-center mt-8 text-sm text-gray-400 flex items-center justify-center gap-2">
                <i data-lucide="lock" class="w-3 h-3"></i>
                Data Anda dienkripsi dan dijaga kerahasiaannya.
            </div>

        </div>
    </section>

    <footer class="bg-white border-t border-gray-100 text-gray-500 py-8 text-center text-sm mt-auto">
        <p>&copy; {{ date('Y') }} RSIA ANDINI.</p>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>