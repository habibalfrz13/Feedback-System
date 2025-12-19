<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Survey Kepuasan - Rumah Sakit ANDINI</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom Style for Font -->
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
        }
        /* Custom animation for pulse effect on cards */
        @keyframes subtle-pulse {
            0%, 100% { box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06); }
            50% { box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.1), 0 4px 6px -4px rgba(37, 99, 235, 0.05); }
        }
        .animate-subtle-pulse {
            animation: subtle-pulse 5s infinite ease-in-out;
        }
    </style>
    
    <!-- Konfigurasi Tailwind untuk warna dan font (Opsional, tapi bagus untuk konsistensi) -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'andini-blue': '#1e3a8a', // Darker Blue for main theme
                        'andini-cyan': '#06b6d4', // Cyan accent
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen">

    <!-- Header / Branding Section (Optional but good practice) -->
    <div class="bg-white border-b border-gray-200 py-3 px-6 shadow-sm flex-shrink-0">
        <div class="container mx-auto flex items-center justify-center sm:justify-start">
            <span class="text-xl font-extrabold text-andini-blue tracking-wide">RSIA</span>
            <span class="text-xl font-light text-andini-blue ml-1">ANDINI</span>
        </div>
    </div>
    
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-andini-blue to-blue-600 text-white py-16 sm:py-24 shadow-lg flex-shrink-0">
        <div class="container mx-auto px-6 text-center">
            <p class="text-andini-cyan text-sm font-semibold uppercase tracking-widest mb-3">Feedback Anda Penting</p>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold mb-4 leading-tight">
                Apakah Anda Puas dengan Layanan Kami?
            </h1>
            <p class="text-base sm:text-lg max-w-3xl mx-auto opacity-90">
                Kami sangat menghargai setiap masukan. Umpan balik Anda adalah kunci kami untuk terus meningkatkan kualitas layanan dan fasilitas di Rumah Sakit Ibu dan Anak ANDINI.
            </p>
        </div>
    </section>

    <!-- Feedback Cards -->
    <section class="py-16 md:py-24 flex-grow">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-2xl font-bold text-slate-700 mb-10">Pilih salah satu opsi di bawah:</h2>
            
            <div class="grid md:grid-cols-2 gap-8 md:gap-12 max-w-4xl mx-auto">

                <!-- Puas Card -->
                <a href="https://g.page/r/CUZ5bxcXzN5SEBM/review" target="_blank" 
                   class="feedback-card bg-white rounded-2xl shadow-xl p-8 sm:p-12 flex flex-col items-center 
                          transform hover:scale-[1.03] transition duration-500 ease-out 
                          border-4 border-transparent hover:border-green-300 cursor-pointer 
                          animate-subtle-pulse">
                    
                    <div class="bg-green-500 text-white w-24 h-24 rounded-full flex items-center justify-center mb-6 
                                text-5xl transition-transform duration-300 hover:rotate-6">
                        👍
                    </div>
                    
                    <h3 class="text-3xl font-extrabold text-slate-800 mb-3">Puas</h3>
                    
                    <p class="text-gray-500 text-base leading-relaxed">
                        Terima kasih atas pengalaman positif Anda! Klik untuk memberikan ulasan bintang 5 dan Review Terbaik Anda di Google.
                    </p>
                    <span class="mt-4 inline-block text-sm font-semibold text-green-600 hover:text-green-700 transition">
                        Tinggalkan Review Kami →
                    </span>
                </a>

                <!-- Tidak Puas Card -->
                <a href="{{ route('complaint.create') }}" 
                   class="feedback-card bg-white rounded-2xl shadow-xl p-8 sm:p-12 flex flex-col items-center 
                          transform hover:scale-[1.03] transition duration-500 ease-out 
                          border-4 border-transparent hover:border-red-300 cursor-pointer">
                    
                    <div class="bg-red-500 text-white w-24 h-24 rounded-full flex items-center justify-center mb-6 
                                text-5xl transition-transform duration-300 hover:-rotate-6">
                        👎
                    </div>
                    
                    <h3 class="text-3xl font-extrabold text-slate-800 mb-3">Tidak Puas</h3>
                    
                    <p class="text-gray-500 text-base leading-relaxed">
                        Kami mohon maaf atas ketidaknyamanan yang Anda alami. Sampaikan keluhan Anda secara langsung agar dapat segera kami tindaklanjuti.
                    </p>
                    <span class="mt-4 inline-block text-sm font-semibold text-red-600 hover:text-red-700 transition">
                        Laporkan Keluhan →
                    </span>
                </a>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-400 py-8 text-center text-sm flex-shrink-0">
        <div class="container mx-auto px-6">
            &copy; {{ date('Y') }} Rumah Sakit Ibu dan Anak ANDINI.
            <div class="mt-1 text-xs text-gray-500">
                Develope and Design oleh Team IT RSIA ANDINI.
            </div>
        </div>
    </footer>

</body>
</html>