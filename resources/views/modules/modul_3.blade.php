@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="max-w-5xl mx-auto pb-12">

    <div class="relative bg-gradient-to-r from-violet-600 to-indigo-700 rounded-2xl shadow-xl overflow-hidden mb-10 animate__animated animate__fadeInDown">
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="relative p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-2/3">
                <div class="inline-flex items-center px-3 py-1 mb-4 text-xs font-semibold tracking-wider text-violet-100 uppercase bg-white/20 rounded-full backdrop-blur-sm border border-white/20">
                    <span class="w-2 h-2 mr-2 bg-violet-300 rounded-full animate-pulse"></span>
                    Modul 3
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold leading-tight mb-3">
                    Protokol & <br>Model OSI Layer
                </h2>
                <p class="text-violet-100 text-lg opacity-90">
                    Memahami "bahasa" standar bagaimana komputer saling berkomunikasi melalui 7 lapisan logika.
                </p>
            </div>
            <div class="md:w-1/3 mt-6 md:mt-0 flex justify-center">
                <div class="relative w-40 h-40 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-md border border-white/30 shadow-2xl animate__animated animate__zoomIn animate__delay-1s">
                     <span class="text-5xl font-bold text-white/90">7</span>
                     <span class="absolute text-xs text-white/70 bottom-8">Layers</span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-8 border-l-4 border-violet-500 animate__animated animate__fadeIn">
        <h3 class="text-xl font-bold text-gray-800 mb-2">Definisi Protokol</h3>
        <p class="text-gray-600">
            Protokol adalah aturan standar komunikasi data. Model referensi yang wajib dihafal adalah <strong>OSI 7 Layer</strong>. Bayangkan ini sebagai prosedur pengiriman paket: dari membungkus barang (Application) sampai truk berjalan di aspal (Physical).
        </p>
        <div class="mt-4 flex justify-center">
            
        </div>
    </div>

    <div class="mb-8 mx-auto max-w-2xl animate__animated animate__flipInX animate__delay-1s">
        <div class="bg-yellow-50 border-2 border-dashed border-yellow-400 rounded-xl p-4 text-center cursor-pointer hover:bg-yellow-100 transition">
            <span class="block text-xs font-bold text-yellow-600 tracking-wide uppercase mb-1">💡 Tips Hafalan CASN (Bawah ke Atas)</span>
            <h4 class="text-lg font-bold text-gray-800">
                <span class="text-red-500">P</span>ak 
                <span class="text-red-500">D</span>e 
                <span class="text-red-500">N</span>oto 
                <span class="text-blue-600">T</span>idak 
                <span class="text-purple-600">S</span>uka 
                <span class="text-purple-600">P</span>ake 
                <span class="text-purple-600">A</span>las
            </h4>
            <p class="text-xs text-gray-500 mt-1">(Physical, Data Link, Network, Transport, Session, Presentation, Application)</p>
        </div>
    </div>

    <div class="space-y-3">
        
        <div class="group relative bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300 border-l-8 border-purple-600 overflow-hidden hover:ml-2 animate__animated animate__fadeInLeft animate__delay-1s">
            <div class="absolute right-0 top-0 bottom-0 w-24 bg-gradient-to-l from-purple-50 to-transparent opacity-0 group-hover:opacity-100 transition"></div>
            <div class="p-4 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-purple-200 group-hover:text-purple-600 transition">7</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-purple-800 text-lg">Application</h4>
                    <span class="text-xs bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full">Upper Layer</span>
                </div>
                <div class="md:w-5/12 text-sm text-gray-600 mt-2 md:mt-0">
                    Antarmuka pengguna dengan jaringan. Tempat user berinteraksi.
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-mono bg-gray-100 border border-gray-300 px-2 py-1 rounded text-gray-600">HTTP, FTP, Email</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300 border-l-8 border-purple-500 overflow-hidden hover:ml-2 animate__animated animate__fadeInLeft" style="animation-delay: 1.1s">
            <div class="p-4 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-purple-200 group-hover:text-purple-500 transition">6</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-purple-800 text-lg">Presentation</h4>
                </div>
                <div class="md:w-5/12 text-sm text-gray-600 mt-2 md:mt-0">
                    Penerjemah data. Menangani format, <strong>enkripsi</strong>, dan kompresi.
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-mono bg-gray-100 border border-gray-300 px-2 py-1 rounded text-gray-600">JPEG, SSL, ASCII</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300 border-l-8 border-purple-400 overflow-hidden hover:ml-2 animate__animated animate__fadeInLeft" style="animation-delay: 1.2s">
            <div class="p-4 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-purple-200 group-hover:text-purple-400 transition">5</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-purple-800 text-lg">Session</h4>
                </div>
                <div class="md:w-5/12 text-sm text-gray-600 mt-2 md:mt-0">
                    "Polisi Lalu Lintas". Mengelola sesi koneksi (buka/tutup percakapan).
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-mono bg-gray-100 border border-gray-300 px-2 py-1 rounded text-gray-600">NetBIOS, SQL</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-blue-50 rounded-lg shadow-md hover:shadow-xl transition-all duration-300 border-l-8 border-blue-600 overflow-hidden hover:scale-[1.02] z-10 animate__animated animate__fadeInLeft" style="animation-delay: 1.3s">
            <div class="p-5 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-blue-200 group-hover:text-blue-600 transition">4</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-blue-800 text-xl">Transport</h4>
                    <span class="text-xs bg-blue-200 text-blue-800 px-2 py-0.5 rounded-full">Heart of OSI</span>
                </div>
                <div class="md:w-5/12 text-sm text-gray-700 mt-2 md:mt-0 font-medium">
                    Menjamin pengiriman data handal (Reliable), error recovery, dan segmentasi data.
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-bold font-mono bg-white border border-blue-300 px-2 py-1 rounded text-blue-600 shadow-sm">TCP, UDP</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300 border-l-8 border-teal-500 overflow-hidden hover:ml-2 animate__animated animate__fadeInLeft" style="animation-delay: 1.4s">
            <div class="p-4 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-teal-100 group-hover:text-teal-500 transition">3</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-teal-800 text-lg">Network</h4>
                    <span class="text-xs bg-teal-100 text-teal-600 px-2 py-0.5 rounded-full">Media Layer</span>
                </div>
                <div class="md:w-5/12 text-sm text-gray-600 mt-2 md:mt-0">
                    Menentukan rute terbaik (Routing) & Pengalamatan Logis (IP Address).
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-mono bg-gray-100 border border-gray-300 px-2 py-1 rounded text-gray-600">Router, IP</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300 border-l-8 border-teal-400 overflow-hidden hover:ml-2 animate__animated animate__fadeInLeft" style="animation-delay: 1.5s">
            <div class="p-4 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-teal-100 group-hover:text-teal-400 transition">2</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-teal-800 text-lg">Data Link</h4>
                </div>
                <div class="md:w-5/12 text-sm text-gray-600 mt-2 md:mt-0">
                    Akses media fisik & Pengalamatan Fisik (MAC Address). Deteksi error frame.
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-mono bg-gray-100 border border-gray-300 px-2 py-1 rounded text-gray-600">Switch, MAC</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-white rounded-lg shadow hover:shadow-lg transition-all duration-300 border-l-8 border-teal-300 overflow-hidden hover:ml-2 animate__animated animate__fadeInLeft" style="animation-delay: 1.6s">
            <div class="p-4 md:flex items-center">
                <div class="md:w-1/12 font-black text-3xl text-teal-100 group-hover:text-teal-300 transition">1</div>
                <div class="md:w-3/12">
                    <h4 class="font-bold text-teal-800 text-lg">Physical</h4>
                </div>
                <div class="md:w-5/12 text-sm text-gray-600 mt-2 md:mt-0">
                    Media transmisi fisik. Mengubah data menjadi sinyal listrik/cahaya (Bit mentah).
                </div>
                <div class="md:w-3/12 mt-2 md:mt-0 text-right">
                    <span class="text-xs font-mono bg-gray-100 border border-gray-300 px-2 py-1 rounded text-gray-600">Kabel UTP, Hub</span>
                </div>
            </div>
        </div>

    </div>
    <div class="mt-12 flex justify-between items-center border-t border-gray-200 pt-8">
        <a href="{{ route('modul.2') }}" class="flex items-center text-gray-500 hover:text-violet-600 transition-colors font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Modul 2
        </a>

        <a href="{{ route('modul.4') }}" class="group relative inline-flex items-center justify-center px-8 py-3 text-lg font-medium text-white transition-all duration-200 bg-violet-600 rounded-full hover:bg-violet-700 hover:shadow-lg hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-600">
            <span>Lanjut ke Modul 4: IP Address</span>
            <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </a>
    </div>

</div>
@endsection