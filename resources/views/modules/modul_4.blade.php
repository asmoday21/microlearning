@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<script src="//unpkg.com/alpinejs" defer></script>

<div class="max-w-5xl mx-auto pb-12">

    <div class="relative bg-slate-900 rounded-2xl shadow-xl overflow-hidden mb-10 animate__animated animate__fadeInDown">
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#22c55e 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="relative p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-2/3 z-10">
                <div class="inline-flex items-center px-3 py-1 mb-4 text-xs font-mono font-semibold tracking-wider text-green-400 uppercase bg-green-900/30 rounded border border-green-500/30">
                    <span class="mr-2">BINARY_MODE: ON</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold leading-tight mb-3 font-mono">
                    IP Addressing & <br><span class="text-green-500">Subnetting</span>
                </h2>
                <p class="text-slate-300 text-lg opacity-90 max-w-lg">
                    Memahami logika matematika di balik pengalamatan jaringan. Kunci utama seorang Network Engineer.
                </p>
            </div>
            <div class="md:w-1/3 mt-6 md:mt-0 flex justify-center z-10">
                
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-600 shadow-2xl transform rotate-3 hover:rotate-0 transition duration-500 animate__animated animate__fadeInRight animate__delay-1s">
                    <div class="flex space-x-2 font-mono text-xl font-bold">
                        <span class="bg-gray-700 px-2 py-1 rounded text-white">192</span>
                        <span class="bg-gray-700 px-2 py-1 rounded text-white">168</span>
                        <span class="bg-green-600 px-2 py-1 rounded text-white">100</span>
                        <span class="bg-green-600 px-2 py-1 rounded text-white">1</span>
                    </div>
                    <div class="mt-2 text-center text-xs text-gray-400 font-mono">IPv4 Address</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-12">
        <h3 class="flex items-center text-2xl font-bold text-gray-800 mb-6 border-l-4 border-blue-600 pl-3">
            Klasifikasi IP Address
        </h3>
        <p class="mb-6 text-gray-600">IP Address adalah identitas unik perangkat. Terbagi menjadi IP Public (Internet) dan IP Private (Lokal/LAN).</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-purple-500">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800">Kelas A</h4>
                    <span class="bg-purple-100 text-purple-700 text-xs font-bold px-2 py-1 rounded">Large</span>
                </div>
                <div class="text-center my-4">
                    <svg class="w-12 h-12 mx-auto text-purple-300 group-hover:text-purple-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <p class="text-gray-600 text-sm text-center mb-4">Digunakan untuk jaringan skala raksasa (ISP/Perusahaan Multinasional).</p>
                <div class="bg-gray-50 p-3 rounded text-center">
                    <span class="block text-xs text-gray-500 uppercase font-bold">Range IP Pertama</span>
                    <span class="font-mono text-purple-700 font-bold">1 - 126</span>
                </div>
            </div>

            <div class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-blue-500">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800">Kelas B</h4>
                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">Medium</span>
                </div>
                <div class="text-center my-4">
                    <svg class="w-12 h-12 mx-auto text-blue-300 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                </div>
                <p class="text-gray-600 text-sm text-center mb-4">Digunakan untuk jaringan menengah (Kampus/Instansi Besar).</p>
                <div class="bg-gray-50 p-3 rounded text-center">
                    <span class="block text-xs text-gray-500 uppercase font-bold">Range IP Pertama</span>
                    <span class="font-mono text-blue-700 font-bold">128 - 191</span>
                </div>
            </div>

            <div class="group bg-white p-6 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border-t-4 border-teal-500">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800">Kelas C</h4>
                    <span class="bg-teal-100 text-teal-700 text-xs font-bold px-2 py-1 rounded">Small</span>
                </div>
                <div class="text-center my-4">
                    <svg class="w-12 h-12 mx-auto text-teal-300 group-hover:text-teal-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <p class="text-gray-600 text-sm text-center mb-4">Paling umum! Jaringan kecil (Kantor/Rumah/LAN).</p>
                <div class="bg-gray-50 p-3 rounded text-center">
                    <span class="block text-xs text-gray-500 uppercase font-bold">Range IP Pertama</span>
                    <span class="font-mono text-teal-700 font-bold">192 - 223</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-200">
        <div class="bg-gray-800 p-4 border-b border-gray-700 flex justify-between items-center">
            <h3 class="text-white font-mono font-bold flex items-center">
                <span class="text-green-400 mr-2">>_</span> Subnet_Lab_Simulator
            </h3>
            <div class="flex space-x-2">
                <div class="w-3 h-3 rounded-full bg-red-500"></div>
                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                <div class="w-3 h-3 rounded-full bg-green-500"></div>
            </div>
        </div>
        
        <div class="p-6 bg-gray-900 text-green-400 font-mono" x-data="{ cidr: 24 }">
            <p class="text-gray-400 mb-4">Pilih Prefix (CIDR) untuk melihat perubahan perhitungan:</p>
            
            <div class="flex space-x-2 mb-6">
                <button @click="cidr = 24" :class="{'bg-green-600 text-white': cidr === 24, 'bg-gray-700 text-gray-300': cidr !== 24}" class="px-4 py-2 rounded transition">/24</button>
                <button @click="cidr = 25" :class="{'bg-green-600 text-white': cidr === 25, 'bg-gray-700 text-gray-300': cidr !== 25}" class="px-4 py-2 rounded transition">/25</button>
                <button @click="cidr = 26" :class="{'bg-green-600 text-white': cidr === 26, 'bg-gray-700 text-gray-300': cidr !== 26}" class="px-4 py-2 rounded transition">/26</button>
                <button @click="cidr = 27" :class="{'bg-green-600 text-white': cidr === 27, 'bg-gray-700 text-gray-300': cidr !== 27}" class="px-4 py-2 rounded transition">/27</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <div class="mb-4">
                        <span class="text-gray-500 block text-xs uppercase">IP Sample</span>
                        <span class="text-xl text-white">192.168.1.0<span class="text-yellow-400" x-text="'/' + cidr"></span></span>
                    </div>
                    <div class="mb-4">
                        <span class="text-gray-500 block text-xs uppercase">Subnet Mask</span>
                        <span class="text-lg" x-text="cidr === 24 ? '255.255.255.0' : (cidr === 25 ? '255.255.255.128' : (cidr === 26 ? '255.255.255.192' : '255.255.255.224'))"></span>
                    </div>
                </div>

                <div class="bg-black/30 p-4 rounded border border-gray-700">
                    <h5 class="text-white border-b border-gray-700 pb-2 mb-2">Hasil Perhitungan:</h5>
                    <ul class="space-y-2 text-sm">
                        <li class="flex justify-between">
                            <span class="text-gray-400">Total IP:</span>
                            <span class="font-bold text-yellow-300" x-text="Math.pow(2, (32 - cidr))"></span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-400">Usable Hosts:</span>
                            <span class="font-bold text-green-400" x-text="Math.pow(2, (32 - cidr)) - 2"></span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-gray-400">Block Size:</span>
                            <span x-text="Math.pow(2, (32 - cidr))"></span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-6 p-3 bg-yellow-900/30 border border-yellow-600/50 rounded text-yellow-200 text-xs">
                <span class="font-bold">⚠️ Logic:</span> Semakin tinggi angka CIDR (/24 -> /27), semakin <strong>kecil</strong> jumlah host yang tersedia, tetapi jumlah jaringan (subnet) semakin banyak.
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-center animate__animated animate__pulse animate__infinite" style="animation-duration: 4s;">
        <div class="bg-indigo-600 text-white px-6 py-3 rounded-full shadow-lg flex items-center space-x-3 hover:scale-105 transition-transform">
            <svg class="w-6 h-6 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <div>
                <span class="font-bold block text-sm">Rumus Wajib Hafal:</span>
                <span class="font-mono text-yellow-300 font-bold text-lg">Hosts = 2<sup>n</sup> - 2</span>
                <span class="text-xs ml-1 opacity-75">(n = sisa bit 0 pada host)</span>
            </div>
        </div>
    </div>

    <div class="mt-12 flex justify-between items-center border-t border-gray-200 pt-8">
        <a href="{{ route('modul.3') }}" class="flex items-center text-gray-500 hover:text-green-600 transition-colors font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Modul 3
        </a>

        <a href="{{ route('modul.5') }}" class="group relative inline-flex items-center justify-center px-8 py-3 text-lg font-medium text-white transition-all duration-200 bg-green-600 rounded-full hover:bg-green-700 hover:shadow-lg hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-600">
            <span>Lanjut ke Modul 5: Studi Kasus</span>
            <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </a>
    </div>

</div>
@endsection