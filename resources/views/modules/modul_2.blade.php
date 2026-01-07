@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="max-w-5xl mx-auto pb-12">

    <div class="relative bg-gradient-to-br from-cyan-600 to-blue-800 rounded-2xl shadow-xl overflow-hidden mb-10 animate__animated animate__fadeInDown">
        <div class="absolute inset-0 bg-grid-white/[0.1] bg-[size:20px_20px]"></div> <div class="relative p-8 md:p-12 text-white flex flex-col md:flex-row items-center justify-between">
            <div class="md:w-2/3 z-10">
                <div class="inline-flex items-center px-3 py-1 mb-4 text-xs font-semibold tracking-wider text-cyan-100 uppercase bg-white/20 rounded-full backdrop-blur-sm border border-white/20">
                    <span class="w-2 h-2 mr-2 bg-cyan-400 rounded-full animate-pulse"></span>
                    Modul 2
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold leading-tight mb-3">
                    Infrastruktur & <br>Perangkat Keras
                </h2>
                <p class="text-cyan-100 text-lg opacity-90 max-w-lg">
                    Mengenal komponen fisik (Hardware) yang menjadi tulang punggung lalu lintas data.
                </p>
            </div>
            <div class="md:w-1/3 mt-6 md:mt-0 flex justify-center z-10">
                
                <img src="https://img.freepik.com/free-vector/server-room-rack-blockchain-technology-icon_53876-115682.jpg?w=740" 
                     alt="Server Rack Illustration" 
                     class="rounded-xl shadow-2xl border-4 border-white/20 w-48 h-48 object-cover animate__animated animate__zoomIn animate__delay-1s hover:rotate-3 transition-transform duration-500">
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

        <div class="group relative bg-white rounded-2xl p-6 shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border-l-4 border-emerald-500 animate__animated animate__fadeInUp animate__delay-1s">
            <div class="absolute top-4 right-4 bg-emerald-100 text-emerald-600 p-2 rounded-lg group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path></svg>
            </div>
            <h3 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-emerald-600 transition-colors">NIC (Network Interface Card)</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Kartu jaringan fisik yang tertanam di komputer/laptop. Menghubungkan perangkat ke media transmisi.
            </p>
            <div class="mt-4 pt-4 border-t border-gray-100 text-xs font-semibold text-emerald-700 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                Key Point: Memiliki Alamat Fisik (MAC Address)
            </div>
        </div>

        <div class="group relative bg-white rounded-2xl p-6 shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border-l-4 border-orange-500 animate__animated animate__fadeInUp animate__delay-1s">
            <div class="absolute top-4 right-4 bg-orange-100 text-orange-600 p-2 rounded-lg group-hover:bg-orange-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
            </div>
            <h3 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-orange-600 transition-colors">Switch & Hub</h3>
            <div class="space-y-3 mt-3 text-sm">
                <div class="bg-gray-50 p-2 rounded border-l-2 border-gray-300">
                    <span class="font-bold text-gray-500 block text-xs uppercase">Hub</span>
                    <span class="text-gray-600">Mengirim data ke <strong>SEMUA</strong> port (Broadcast). Rawan tabrakan data.</span>
                </div>
                <div class="bg-orange-50 p-2 rounded border-l-2 border-orange-400 shadow-sm">
                    <span class="font-bold text-orange-600 block text-xs uppercase">Switch (Smart)</span>
                    <span class="text-gray-700">Pintar! Mengirim data <strong>HANYA</strong> ke port tujuan berdasarkan MAC Address.</span>
                </div>
            </div>
        </div>

        <div class="group relative bg-white rounded-2xl p-6 shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border-l-4 border-indigo-500 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="absolute top-4 right-4 bg-indigo-100 text-indigo-600 p-2 rounded-lg group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 7m0 13V7"></path></svg>
            </div>
            <h3 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-indigo-600 transition-colors">Router</h3>
            <p class="text-gray-600 text-sm leading-relaxed">
                Penghubung antar jaringan yang berbeda (Beda IP/Segmen).
            </p>
            <div class="mt-4 pt-4 border-t border-gray-100 text-xs font-semibold text-indigo-700 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                Fungsi Utama: Menentukan rute terbaik (Routing)
            </div>
        </div>

        <div class="group relative bg-white rounded-2xl p-6 shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 border-l-4 border-pink-500 animate__animated animate__fadeInUp animate__delay-2s">
            <div class="absolute top-4 right-4 bg-pink-100 text-pink-600 p-2 rounded-lg group-hover:bg-pink-600 group-hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h3 class="font-bold text-xl text-gray-800 mb-2 group-hover:text-pink-600 transition-colors">Media Transmisi</h3>
            <ul class="space-y-3 mt-3">
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-2 h-2 mt-1.5 bg-pink-400 rounded-full mr-2"></span>
                    <span class="text-sm text-gray-600"><strong>Twisted Pair (UTP/STP):</strong> Kabel tembaga standar (Cat5e, Cat6).</span>
                </li>
                <li class="flex items-start">
                    <span class="flex-shrink-0 w-2 h-2 mt-1.5 bg-pink-400 rounded-full mr-2"></span>
                    <span class="text-sm text-gray-600"><strong>Fiber Optic:</strong> Menggunakan cahaya, sangat cepat, tahan gangguan listrik.</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="mt-10 mx-2 animate__animated animate__pulse animate__delay-3s animate__infinite" style="animation-duration: 3s;">
        <div class="bg-yellow-50 border-l-8 border-yellow-400 rounded-r-xl p-6 shadow-sm flex items-start">
            <div class="flex-shrink-0 mr-4">
                <div class="bg-yellow-400 text-white rounded-full p-3 shadow-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                </div>
            </div>
            <div>
                <h4 class="text-xl font-bold text-gray-800 mb-1">Tips Lulus SKB CASN!</h4>
                <p class="text-gray-700">
                    Sering muncul dalam studi kasus: <br>
                    Jika ditanya perangkat untuk menghubungkan <strong>satu jaringan lokal</strong>, jawabannya <span class="bg-yellow-200 px-1 font-bold rounded">Switch (Layer 2)</span>. 
                    Jika menghubungkan <strong>internet atau antar gedung beda IP</strong>, jawabannya <span class="bg-yellow-200 px-1 font-bold rounded">Router (Layer 3)</span>.
                </p>
            </div>
        </div>
    </div>

    <div class="mt-12 flex justify-between items-center border-t border-gray-200 pt-8">
        <a href="{{ route('modul.1') }}" class="flex items-center text-gray-500 hover:text-cyan-600 transition-colors font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Modul 1
        </a>

        <a href="{{ route('modul.3') }}" class="group relative inline-flex items-center justify-center px-8 py-3 text-lg font-medium text-white transition-all duration-200 bg-cyan-600 rounded-full hover:bg-cyan-700 hover:shadow-lg hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-600">
            <span>Lanjut ke Modul 3: OSI Layer</span>
            <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
        </a>
    </div>

</div>
@endsection