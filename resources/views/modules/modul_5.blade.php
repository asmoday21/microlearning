@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<div class="max-w-5xl mx-auto pb-12">

    <div class="relative bg-slate-800 rounded-2xl shadow-xl overflow-hidden mb-10 animate__animated animate__fadeInDown">
        <div class="absolute inset-0 opacity-10" style="background-image: linear-gradient(#3b82f6 1px, transparent 1px), linear-gradient(to right, #3b82f6 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="relative p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-2/3 z-10">
                <div class="inline-flex items-center px-3 py-1 mb-4 text-xs font-semibold tracking-wider text-blue-200 uppercase bg-blue-900/50 rounded border border-blue-500/50">
                    <span class="w-2 h-2 mr-2 bg-blue-400 rounded-full animate-pulse"></span>
                    Modul 5 (Final)
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold leading-tight mb-3">
                    Analisis Kebutuhan <br>& Desain Sistem
                </h2>
                <p class="text-slate-300 text-lg opacity-90">
                    Langkah strategis merancang arsitektur jaringan yang aman, efisien, dan sesuai kebutuhan organisasi.
                </p>
            </div>
            <div class="md:w-1/3 mt-6 md:mt-0 flex justify-center z-10">
                 
                 <div class="relative bg-white p-2 rounded-lg shadow-2xl transform rotate-2 hover:-rotate-1 transition duration-500 animate__animated animate__fadeInUp animate__delay-1s">
                    <svg class="w-32 h-32 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <div class="absolute -bottom-4 -right-4 bg-yellow-400 text-yellow-900 font-bold px-3 py-1 rounded-full shadow-lg text-sm">Audit!</div>
                 </div>
            </div>
        </div>
    </div>

    <div class="relative">
        <div class="hidden md:block absolute left-10 top-0 bottom-0 w-1 bg-slate-200"></div>

        <div class="space-y-12">
            
            <div class="relative pl-0 md:pl-24 group animate__animated animate__fadeInUp animate__delay-1s">
                <div class="hidden md:flex absolute left-4 top-0 w-12 h-12 bg-white border-4 border-indigo-600 rounded-full items-center justify-center font-bold text-xl text-indigo-600 z-10 shadow group-hover:scale-110 transition-transform">1</div>
                
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-indigo-600 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-start mb-4">
                        <div class="md:hidden mr-4 flex-shrink-0 w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
                        <div>
                            <h3 class="font-bold text-2xl text-gray-800">Analisis Kebutuhan Pengguna</h3>
                            <span class="text-indigo-500 font-semibold text-sm">Langkah Pertama: Data Gathering</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Sebelum membeli kabel atau router, hitung dulu jumlah "penduduk" jaringan Anda.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-indigo-50 p-3 rounded-lg flex items-center">
                            <svg class="w-6 h-6 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span class="text-sm font-medium text-indigo-900">Hitung Jumlah Device</span>
                        </div>
                        <div class="bg-indigo-50 p-3 rounded-lg flex items-center">
                            <svg class="w-6 h-6 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span class="text-sm font-medium text-indigo-900">Hitung Bandwidth/User</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative pl-0 md:pl-24 group animate__animated animate__fadeInUp animate__delay-1s">
                <div class="hidden md:flex absolute left-4 top-0 w-12 h-12 bg-white border-4 border-red-500 rounded-full items-center justify-center font-bold text-xl text-red-500 z-10 shadow group-hover:scale-110 transition-transform">2</div>
                
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-red-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-start mb-4">
                        <div class="md:hidden mr-4 flex-shrink-0 w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center font-bold">2</div>
                        <div>
                            <h3 class="font-bold text-2xl text-gray-800">Keamanan & Segmentasi</h3>
                            <span class="text-red-500 font-semibold text-sm">Langkah Kedua: Zoning</span>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-4">
                        Jangan campur semua perangkat dalam satu jaringan datar. Pisahkan berdasarkan fungsi dan tingkat keamanan.
                    </p>
                    <div class="bg-red-50 rounded-lg p-4 border border-red-100">
                        <ul class="space-y-2">
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span class="text-sm text-gray-700"><strong>VLAN / Subnetting:</strong> Pisahkan Divisi Keuangan (Sensitif) dari Divisi Tamu (Umum).</span>
                            </li>
                            <li class="flex items-start">
                                <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span class="text-sm text-gray-700"><strong>DMZ (Demilitarized Zone):</strong> Area khusus untuk server publik (Web Server) agar jika diretas, hacker tidak langsung masuk ke jaringan internal.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="relative pl-0 md:pl-24 group animate__animated animate__fadeInUp animate__delay-2s">
                <div class="hidden md:flex absolute left-4 top-0 w-12 h-12 bg-white border-4 border-amber-500 rounded-full items-center justify-center font-bold text-xl text-amber-500 z-10 shadow group-hover:scale-110 transition-transform">3</div>
                
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-amber-500 hover:shadow-xl transition-all duration-300">
                    <div class="flex items-start mb-4">
                        <div class="md:hidden mr-4 flex-shrink-0 w-10 h-10 bg-amber-500 text-white rounded-full flex items-center justify-center font-bold">3</div>
                        <div>
                            <h3 class="font-bold text-2xl text-gray-800">Analisis Sistem Berjalan</h3>
                            <span class="text-amber-500 font-semibold text-sm">Langkah Ketiga: Evaluasi Lapangan</span>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <p class="text-gray-600">Cari masalah pada infrastruktur lama sebelum melakukan upgrade:</p>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div class="bg-gray-100 p-3 rounded text-center border border-gray-200 hover:bg-red-50 hover:border-red-200 hover:text-red-700 transition">
                                <span class="font-bold block text-sm mb-1">Bottleneck</span>
                                <span class="text-xs text-gray-500">Kemacetan data di satu titik</span>
                            </div>
                            <div class="bg-gray-100 p-3 rounded text-center border border-gray-200 hover:bg-red-50 hover:border-red-200 hover:text-red-700 transition">
                                <span class="font-bold block text-sm mb-1">Legacy Device</span>
                                <span class="text-xs text-gray-500">Perangkat usang (Hub jadul)</span>
                            </div>
                            <div class="bg-gray-100 p-3 rounded text-center border border-gray-200 hover:bg-red-50 hover:border-red-200 hover:text-red-700 transition">
                                <span class="font-bold block text-sm mb-1">Inefficiency</span>
                                <span class="text-xs text-gray-500">Penggunaan internet non-produktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="mt-16 text-center animate__animated animate__zoomIn animate__delay-2s">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl p-8 shadow-2xl relative overflow-hidden text-white">
            <div class="absolute top-0 right-0 -mr-10 -mt-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
            <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>
            
            <h3 class="text-3xl font-extrabold mb-4">🏆 Misi Selesai!</h3>
            <p class="text-lg mb-8 max-w-2xl mx-auto">
                Anda telah mempelajari seluruh materi dasar Jaringan Komputer. Sekarang saatnya menguji pemahaman Anda sebagai persiapan CASN.
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center items-center space-y-4 sm:space-y-0 sm:space-x-6">
                 <a href="{{ route('modul.4') }}" class="text-white hover:text-green-100 font-semibold underline underline-offset-4">
                    Review Kembali Modul 4
                </a>
                <button onclick="celebrate()" class="bg-white text-green-700 font-bold py-3 px-8 rounded-full shadow-lg hover:bg-green-50 hover:scale-105 transition-transform flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Mulai Kuis Evaluasi
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    function celebrate() {
        var duration = 3 * 1000;
        var animationEnd = Date.now() + duration;
        var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 0 };

        function randomInRange(min, max) {
        return Math.random() * (max - min) + min;
        }

        var interval = setInterval(function() {
        var timeLeft = animationEnd - Date.now();

        if (timeLeft <= 0) {
            return clearInterval(interval);
        }

        var particleCount = 50 * (timeLeft / duration);
        // since particles fall down, start a bit higher than random
        confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.1, 0.3), y: Math.random() - 0.2 } }));
        confetti(Object.assign({}, defaults, { particleCount, origin: { x: randomInRange(0.7, 0.9), y: Math.random() - 0.2 } }));
        }, 250);
        
        // Simulasi Redirect setelah 1 detik (Opsional)
        // setTimeout(() => { window.location.href = '/quiz-start'; }, 1500);
    }
</script>
@endsection