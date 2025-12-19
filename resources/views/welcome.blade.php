<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan Pelanggan - RSIA ANDINI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        /* Custom Tailwind Configuration */
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'andini-blue': '#1e3a8a',
                        'andini-cyan': '#06b6d4',
                    }
                }
            }
        }
        
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Glass/Blur Effect (Used in Navbar and Hero) */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        /* Subtle Grid Pattern (Used in Hero) */
        .pattern-grid {
            background-image: radial-gradient(rgba(255, 255, 255, 0.5) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.1;
        }
        
        /* Blob Animation for Hero */
        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        .animate-blob {
            animation: blob 7s infinite cubic-bezier(0.6, -0.28, 0.735, 0.045);
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        
        /* CSS untuk Akordion FAQ */
        .faq-item input[type="checkbox"] {
            display: none;
        }
        .faq-item input[type="checkbox"]:checked ~ .faq-content {
            max-height: 500px; /* Nilai yang cukup besar */
            padding-bottom: 1.5rem; /* pt-6 */
        }
        .faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-in-out, padding 0.4s ease-in-out;
            padding-bottom: 0;
            padding-top: 0;
        }
        .faq-item input[type="checkbox"]:checked ~ .faq-header .toggle-icon {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden">

    <!-- Navigation Bar -->
    <nav class="fixed w-full z-50 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-blue-600 text-white p-1.5 rounded-lg">
                    <i data-lucide="activity" class="w-6 h-6"></i>
                </div>
                <span class="text-xl font-bold text-gray-900 tracking-tight">RSIA <span class="text-blue-600">ANDINI</span></span>
            </div>
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="#" class="hover:text-blue-600 transition">Beranda</a>
                <a href="#layanan" class="hover:text-blue-600 transition">Layanan</a>
                <a href="#faq" class="hover:text-blue-600 transition font-semibold text-blue-600">Panduan</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-cyan-600">
        <div class="absolute inset-0 pattern-grid mix-blend-overlay"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-cyan-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row items-center gap-12 lg:gap-20">
                
                <div class="md:w-1/2 text-center md:text-left text-white">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/30 border border-blue-400/30 backdrop-blur-sm mb-6">
                        <span class="w-2 h-2 rounded-full bg-cyan-300 animate-pulse"></span>
                        <span class="text-xs font-semibold tracking-wide uppercase text-cyan-50">Layanan Pengaduan 24 Jam</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight tracking-tight">
                        Suara Anda Prioritas <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-200 to-white">Kesehatan Kami</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-blue-100 mb-8 leading-relaxed max-w-lg mx-auto md:mx-0">
                        Kami mendengar, kami peduli. Sampaikan keluhan, saran, atau pantau laporan Anda dengan mudah demi pelayanan RSIA Andini yang lebih baik.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                        <a href="{{ route('complaint.create') }}" class="px-8 py-4 rounded-xl bg-white text-blue-700 font-bold text-lg hover:bg-cyan-50 transition shadow-xl shadow-blue-900/10 flex items-center justify-center gap-2 group">
                            Buat Laporan
                            <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="#tracking" class="px-8 py-4 rounded-xl bg-blue-800/40 border border-blue-400/30 backdrop-blur-md text-white font-semibold text-lg hover:bg-blue-800/60 transition flex items-center justify-center gap-2">
                            <i data-lucide="search" class="w-5 h-5"></i>
                            Cek Status
                        </a>
                    </div>
                </div>

                <div class="md:w-1/2 relative">
                    <img src="https://img.freepik.com/free-vector/customer-support-flat-illustration_23-2148889374.jpg?w=996&t=st=1701234567~exp=1701235167~hmac=xyz" 
                            alt="Ilustrasi Layanan" 
                            class="w-full max-w-lg mx-auto rounded-2xl shadow-2xl border-4 border-white/20 transform md:rotate-2 hover:rotate-0 transition duration-500">
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0">
            <svg class="fill-slate-50 w-full h-16 md:h-24" viewBox="0 0 1440 320" preserveAspectRatio="none">
                <path d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="layanan" class="py-20 -mt-10 relative z-20">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-blue-600 font-bold uppercase tracking-wider text-sm mb-2">Layanan Kami</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900">Apa yang bisa kami bantu?</h3>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                
                <a href="{{ route('complaint.create') }}" class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300 border border-gray-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-red-500 w-16 h-16 rounded-bl-full opacity-10 group-hover:scale-150 transition duration-500"></div>
                    <div class="bg-red-50 w-14 h-14 rounded-xl flex items-center justify-center mb-6 text-red-600 group-hover:bg-red-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="file-warning" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Buat Pengaduan</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Sampaikan keluhan terkait fasilitas atau pelayanan medis secara resmi dan aman.</p>
                    <div class="mt-6 flex items-center text-red-600 font-semibold text-sm">
                        Mulai Lapor <i data-lucide="chevron-right" class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>

                <a href="{{ route('saran.create') }}" class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl hover:-translate-y-2 transition duration-300 border border-gray-100 relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-amber-500 w-16 h-16 rounded-bl-full opacity-10 group-hover:scale-150 transition duration-500"></div>
                    <div class="bg-amber-50 w-14 h-14 rounded-xl flex items-center justify-center mb-6 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="lightbulb" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3 text-gray-900">Kotak Saran</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Punya ide untuk RSIA Andini? Berikan masukan agar kami bisa melayani lebih baik.</p>
                    <div class="mt-6 flex items-center text-amber-600 font-semibold text-sm">
                        Beri Masukan <i data-lucide="chevron-right" class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform"></i>
                    </div>
                </a>

                <div id="tracking" class="group bg-blue-900 rounded-2xl p-8 shadow-xl text-white relative overflow-hidden col-span-1 md:col-span-1">
                    <div class="absolute inset-0 bg-blue-600 opacity-20 pattern-grid"></div>
                    <div class="relative z-10">
                        <div class="bg-white/10 w-14 h-14 rounded-xl flex items-center justify-center mb-6 backdrop-blur-sm">
                            <i data-lucide="radar" class="w-7 h-7 text-cyan-300"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Cek Status Laporan</h3>
                        <p class="text-blue-100 text-sm mb-6">Masukkan Kode Tiket untuk melihat sejauh mana laporan Anda diproses.</p>
                        
                        <form action="{{ route('complaint.search') }}" method="GET" class="relative">
                            <input type="text" name="kode_laporan" placeholder="Cari: TIKET-1234" 
                                class="w-full bg-blue-800/50 border border-blue-400/30 rounded-lg py-3 px-4 text-white placeholder-blue-300 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:bg-blue-800 transition"
                                required>
                            <button type="submit" class="absolute right-2 top-2.5 bg-cyan-500 hover:bg-cyan-400 text-blue-900 p-1.5 rounded-md transition">
                                <i data-lucide="arrow-right" class="w-4 h-3"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Why Us Section (Sudah bagus, tidak diubah) -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row items-center gap-16">
                <div class="md:w-1/2">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-gradient-to-r from-blue-100 to-cyan-50 rounded-full blur-2xl opacity-50"></div>
                        <img src="https://img.freepik.com/free-vector/doctors-concept-illustration_114360-1515.jpg" alt="Kepercayaan" class="relative rounded-2xl shadow-lg border border-gray-100">
                    </div>
                </div>
                <div class="md:w-1/2">
                    <h2 class="text-3xl font-bold mb-6 text-gray-900">Mengapa Lapor di Sini?</h2>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                <i data-lucide="shield-check" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">Privasi Terjaga</h4>
                                <p class="text-gray-600 text-sm">Identitas pelapor dan isi laporan dijamin kerahasiaannya oleh manajemen RS.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                                <i data-lucide="clock" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">Respon Cepat</h4>
                                <p class="text-gray-600 text-sm">Tim kami berdedikasi untuk merespon setiap laporan dalam waktu maksimal 2x24 jam.</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center text-purple-600">
                                <i data-lucide="activity" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">Transparan</h4>
                                <p class="text-gray-600 text-sm">Pantau setiap progres penyelesaian masalah Anda secara real-time melalui fitur tracking.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PANDUAN (FAQ) SECTION - THE NEW SECTION -->
    <section id="faq" class="py-20 bg-slate-100">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-16">
                <h2 class="text-blue-600 font-bold uppercase tracking-wider text-sm mb-2">Panduan Pengaduan</h2>
                <h3 class="text-3xl md:text-4xl font-bold text-gray-900">Pertanyaan Yang Sering Diajukan</h3>
                <p class="text-gray-600 mt-4 max-w-xl mx-auto">Temukan jawaban atas pertanyaan umum seputar prosedur pelaporan, kerahasiaan data, dan waktu respon kami.</p>
            </div>

            <!-- Accordion FAQ -->
            <div class="space-y-4">
                
                <!-- FAQ Item 1 -->
                <div class="faq-item bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <input type="checkbox" id="faq1">
                    <label for="faq1" class="faq-header flex justify-between items-center p-6 cursor-pointer hover:bg-slate-50 transition-colors duration-200">
                        <span class="text-lg font-semibold text-gray-800">Bagaimana cara membuat laporan keluhan baru?</span>
                        <i data-lucide="chevron-down" class="toggle-icon w-6 h-6 text-blue-600 transition-transform duration-300"></i>
                    </label>
                    <div class="faq-content px-6 text-gray-600">
                        <p class="mb-4">Sangat mudah! Anda dapat mengklik tombol "Buat Laporan" atau menavigasi ke halaman form pengaduan. Isi detail keluhan Anda (termasuk unit, tanggal kejadian, dan deskripsi masalah) secara jelas. Setelah dikirim, Anda akan menerima Kode Tiket unik.</p>
                        <p class="font-medium text-sm text-blue-500">Lihat Layanan > Buat Pengaduan.</p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <input type="checkbox" id="faq2">
                    <label for="faq2" class="faq-header flex justify-between items-center p-6 cursor-pointer hover:bg-slate-50 transition-colors duration-200">
                        <span class="text-lg font-semibold text-gray-800">Apakah identitas saya terjamin kerahasiaannya?</span>
                        <i data-lucide="chevron-down" class="toggle-icon w-6 h-6 text-blue-600 transition-transform duration-300"></i>
                    </label>
                    <div class="faq-content px-6 text-gray-600">
                        <p>Ya. Kami sangat menjunjung tinggi privasi Anda. Semua informasi pribadi dan detail laporan bersifat rahasia dan hanya dapat diakses oleh tim manajemen internal yang bertanggung jawab untuk investigasi dan tindak lanjut.</p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <input type="checkbox" id="faq3">
                    <label for="faq3" class="faq-header flex justify-between items-center p-6 cursor-pointer hover:bg-slate-50 transition-colors duration-200">
                        <span class="text-lg font-semibold text-gray-800">Berapa lama waktu yang dibutuhkan untuk mendapatkan respon?</span>
                        <i data-lucide="chevron-down" class="toggle-icon w-6 h-6 text-blue-600 transition-transform duration-300"></i>
                    </label>
                    <div class="faq-content px-6 text-gray-600">
                        <p>Tim layanan pelanggan kami berupaya memberikan respon awal (pemberitahuan penerimaan laporan) dalam waktu maksimal **2 jam** kerja. Untuk resolusi atau tindak lanjut penuh, kami menargetkan penyelesaian dalam waktu **2x24 jam** sejak laporan diterima.</p>
                    </div>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="faq-item bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                    <input type="checkbox" id="faq4">
                    <label for="faq4" class="faq-header flex justify-between items-center p-6 cursor-pointer hover:bg-slate-50 transition-colors duration-200">
                        <span class="text-lg font-semibold text-gray-800">Bagaimana cara melacak status laporan saya?</span>
                        <i data-lucide="chevron-down" class="toggle-icon w-6 h-6 text-blue-600 transition-transform duration-300"></i>
                    </label>
                    <div class="faq-content px-6 text-gray-600">
                        <p>Anda dapat melacaknya di bagian "Cek Status Laporan" (geser ke atas sedikit dari bagian ini). Masukkan Kode Tiket unik yang Anda terima saat membuat laporan, dan sistem akan menampilkan status, progres, dan komentar terbaru dari tim penanganan.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <div class="col-span-1 md:col-span-2">
                    <h3 class="text-2xl font-bold text-white mb-4">RSIA ANDINI</h3>
                    <p class="text-slate-400 max-w-sm">Memberikan pelayanan kesehatan ibu dan anak terbaik dengan hati yang tulus dan fasilitas modern.</p>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-cyan-400 transition">Beranda</a></li>
                        <li><a href="{{ route('complaint.create') }}" class="hover:text-cyan-400 transition">Buat Pengaduan</a></li>
                        <li><a href="#tracking" class="hover:text-cyan-400 transition">Cek Status</a></li>
                        <li><a href="#faq" class="hover:text-cyan-400 transition">Panduan (FAQ)</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-semibold mb-4">Hubungi Kami</h4>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-cyan-400"></i> (0761) 33850 - 33612</li>
                        <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-cyan-400"></i> humas@rsiaandini.com</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} RSIA ANDINI. Developed by IT Team.
            </div>
        </div>
    </footer>

    <script>
        // Inisialisasi Lucide Icons
        lucide.createIcons();
        
        // Memperbaiki icon di form tracking (karena di form sebelumnya menggunakan SVG, ini mengembalikannya ke lucide icon)
        const searchButton = document.querySelector('#tracking button[type="submit"]');
        if (searchButton) {
            searchButton.innerHTML = '<i data-lucide="arrow-right" class="w-4 h-4"></i>';
            lucide.createIcons(); 
        }

        // Script untuk Navbar Fixed (Opsional: mengubah warna navbar saat scroll, untuk meningkatkan keterbacaan)
        const navbar = document.querySelector('nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg', 'border-gray-200');
            } else {
                navbar.classList.remove('shadow-lg', 'border-gray-200');
            }
        });
    </script>
</body>
</html>