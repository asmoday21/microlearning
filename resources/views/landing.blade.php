@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="relative overflow-hidden">
    
    <div class="relative z-10 pt-10 pb-20 lg:pt-20 lg:pb-28">
        <div class="container mx-auto px-4 text-center">
            
            <div class="inline-flex items-center px-3 py-1 rounded-full border border-blue-200 bg-blue-50 text-blue-800 text-xs font-semibold uppercase tracking-wide mb-6 animate__animated animate__fadeInDown">
                <span class="w-2 h-2 bg-blue-600 rounded-full mr-2 animate-pulse"></span>
                Microlearning Pranata Komputer
            </div>

            <h1 class="text-4xl tracking-tight font-extrabold text-slate-900 sm:text-5xl md:text-6xl mb-6 animate__animated animate__fadeInUp">
                Analisis Kebutuhan <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 typing-effect">
                    Sistem Jaringan Komputer
                </span>
            </h1>

            <p class="mt-4 max-w-2xl mx-auto text-xl text-slate-600 animate__animated animate__fadeInUp animate__delay-1s">
                Kompetensi teknis esensial untuk mendukung operasional TI instansi. 
                Disajikan khusus untuk <strong class="text-slate-800 underline decoration-yellow-400 decoration-4">Pranata Komputer</strong> dalam format <em>Microlearning</em> yang ringkas.
            </p>

            <div class="mt-10 flex justify-center animate__animated animate__zoomIn animate__delay-1s">
                <a href="{{ route('modul.1') }}" class="group relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white transition-all duration-200 bg-blue-600 rounded-full hover:bg-blue-700 hover:shadow-2xl hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600">
                    <span>Mulai Pembelajaran</span>
                    <span class="absolute -right-2 -top-2 w-5 h-5 bg-yellow-400 rounded-full animate-ping opacity-75"></span>
                    <svg class="w-5 h-5 ml-2 -mr-1 transition-transform group-hover:translate-x-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                </a>
            </div>
            
            <p class="mt-4 text-sm text-slate-400 animate__animated animate__fadeIn animate__delay-2s">
                Bagian dari metode <strong>Blended Learning</strong> • Estimasi waktu: 15 Menit
            </p>
        </div>
    </div>

    <div class="bg-white py-16 relative">
        <div class="absolute top-0 left-0 transform -translate-x-1/2 -translate-y-1/2">
            <div class="w-64 h-64 bg-blue-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70"></div>
        </div>
        
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h3 class="text-2xl font-bold text-slate-900">Apa yang akan Anda pelajari?</h3>
                <div class="w-16 h-1 bg-blue-600 mx-auto mt-2 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                        <svg class="w-6 h-6 text-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 mb-2">Konsep & Definisi</h4>
                    <p class="text-sm text-slate-600">Memahami pengertian dasar analisis kebutuhan sistem jaringan komputer secara komprehensif.</p>
                </div>

                <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-green-600 transition-colors">
                        <svg class="w-6 h-6 text-green-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 mb-2">Tujuan Analisis</h4>
                    <p class="text-sm text-slate-600">Mengidentifikasi <strong>why</strong> dan <strong>goals</strong> di balik perancangan infrastruktur jaringan yang efektif.</p>
                </div>

                <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-purple-600 transition-colors">
                        <svg class="w-6 h-6 text-purple-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 mb-2">Komponen Jaringan</h4>
                    <p class="text-sm text-slate-600">Bedah komponen teknis: Perangkat keras, topologi, hingga kebutuhan bandwidth.</p>
                </div>

                <div class="bg-slate-50 rounded-xl p-6 border border-slate-100 hover:shadow-xl hover:bg-white hover:-translate-y-2 transition-all duration-300 group">
                    <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mb-4 group-hover:bg-amber-600 transition-colors">
                        <svg class="w-6 h-6 text-amber-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 mb-2">Peran Prakom</h4>
                    <p class="text-sm text-slate-600">Apa tugas spesifik seorang Pranata Komputer dalam siklus analisis ini?</p>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection