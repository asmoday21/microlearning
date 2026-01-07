@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="max-w-5xl mx-auto pb-12">
    
    <div class="relative bg-gradient-to-r from-indigo-600 to-purple-700 rounded-2xl shadow-xl overflow-hidden mb-10 animate__animated animate__fadeInDown">
        <div class="absolute inset-0 bg-black opacity-20"></div>
        <div class="relative p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-2/3">
                <div class="inline-block px-3 py-1 mb-4 text-xs font-semibold tracking-wider text-indigo-100 uppercase bg-indigo-500 rounded-full bg-opacity-50 backdrop-blur-sm">
                    Modul 1
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold leading-tight mb-4">
                    Konsep Dasar & <br>Klasifikasi Jaringan
                </h2>
                <p class="text-indigo-100 text-lg opacity-90">
                    Memahami fondasi bagaimana data bergerak dari satu titik ke titik lain dalam dunia digital.
                </p>
            </div>
            <div class="md:w-1/3 mt-6 md:mt-0 flex justify-center">
               <img src="https://img.freepik.com/free-vector/global-data-security-personal-data-security-cyber-data-security-online-concept-illustration-internet-security-information-privacy-protection_1150-37336.jpg?w=740&t=st=1678901234~exp=1678901834~hmac=xyz" 
                    alt="Network Illustration" 
                    class="rounded-full shadow-2xl border-4 border-white/20 w-48 h-48 object-cover animate__animated animate__zoomIn animate__delay-1s hover:scale-105 transition-transform duration-500">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8 mb-10 border-l-8 border-indigo-500 animate__animated animate__fadeInUp animate__delay-1s">
        <h3 class="flex items-center text-2xl font-bold text-gray-800 mb-4">
            <svg class="w-8 h-8 mr-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            Apa itu Jaringan Komputer?
        </h3>
        <p class="text-gray-600 text-lg leading-relaxed">
            "Jaringan komputer adalah sekumpulan perangkat yang saling terhubung untuk <span class="font-semibold text-indigo-600 bg-indigo-50 px-1 rounded">berbagi sumber daya</span>, media komunikasi, dan integrasi data. Tujuannya adalah membawa informasi secara tepat tanpa kesalahan dari pengirim (transmitter) ke penerima (receiver)."
        </p>
    </div>

    <h3 class="text-2xl font-bold text-gray-800 mb-6 pl-2 border-l-4 border-purple-500 animate__animated animate__fadeIn animate__delay-1s">
        Klasifikasi Berdasarkan Jangkauan
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
        
        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-gray-100 animate__animated animate__fadeInUp animate__delay-1s">
            <div class="h-2 bg-blue-500 group-hover:h-3 transition-all"></div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">1. PAN</h4>
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">Personal</span>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-blue-50 p-3 rounded-lg mr-4 group-hover:bg-blue-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-1">Jarak: 6 - 9 meter</p>
                        <p class="text-gray-600 text-sm leading-snug">Jaringan jarak sangat dekat. Contoh: Laptop ke HP via Bluetooth atau USB.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-gray-100 animate__animated animate__fadeInUp animate__delay-1s">
            <div class="h-2 bg-green-500 group-hover:h-3 transition-all"></div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800 group-hover:text-green-600 transition-colors">2. LAN</h4>
                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">Local</span>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-green-50 p-3 rounded-lg mr-4 group-hover:bg-green-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-1">Jarak: 10 - 300 meter</p>
                        <p class="text-gray-600 text-sm leading-snug">Mencakup gedung/kampus. Teknologi umum: Ethernet (kabel) & Wi-Fi.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-gray-100 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="h-2 bg-yellow-500 group-hover:h-3 transition-all"></div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800 group-hover:text-yellow-600 transition-colors">3. MAN</h4>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">Metropolitan</span>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-yellow-50 p-3 rounded-lg mr-4 group-hover:bg-yellow-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-1">Jarak: 10 - 50 km</p>
                        <p class="text-gray-600 text-sm leading-snug">Antar kantor dalam satu kota. Gabungan beberapa LAN dengan kecepatan tinggi.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="group bg-white rounded-xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden border border-gray-100 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="h-2 bg-red-500 group-hover:h-3 transition-all"></div>
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800 group-hover:text-red-600 transition-colors">4. WAN</h4>
                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-0.5 rounded">Wide</span>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 bg-red-50 p-3 rounded-lg mr-4 group-hover:bg-red-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-500 mb-1">Cakupan: Negara / Benua</p>
                        <p class="text-gray-600 text-sm leading-snug">Menggunakan satelit atau kabel serat optik bawah laut.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="flex justify-end pt-6 border-t border-gray-200">
        <a href="{{ route('modul.2') }}" class="group relative inline-flex items-center justify-center px-8 py-3 text-lg font-medium text-white transition-all duration-200 bg-indigo-600 rounded-full hover:bg-indigo-700 hover:shadow-lg hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-600">
            <span>Lanjut ke Modul 2</span>
            <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            <div class="absolute inset-0 rounded-full ring-2 ring-white/20 group-hover:ring-white/40 animate-pulse"></div>
        </a>
    </div>

</div>
@endsection