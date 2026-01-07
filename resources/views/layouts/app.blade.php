<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Microlearning CASN - Jaringan Komputer</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; } /* Sembunyikan elemen Alpine sebelum dimuat */
    </style>
</head>

<body class="bg-gray-50 text-slate-800 antialiased flex flex-col min-h-screen">

    <nav x-data="{ mobileMenuOpen: false }" class="bg-blue-700/95 backdrop-blur-md text-white shadow-lg sticky top-0 z-50 border-b border-blue-600">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex justify-between items-center h-16">
                
                <a href="/" class="flex items-center space-x-2 group">
                    <div class="bg-white p-1.5 rounded-lg group-hover:rotate-12 transition-transform duration-300">
                        <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg tracking-tight">CASN <span class="font-light text-blue-200">Learning</span></h1>
                    </div>
                </a>

                <div class="hidden md:flex space-x-1">
                    <a href="/" 
                       class="px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200 flex items-center
                       {{ request()->is('/') ? 'bg-blue-800 text-white shadow-inner' : 'text-blue-100 hover:bg-blue-600 hover:text-white' }}">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Beranda
                    </a>

                    @foreach(range(1, 5) as $i)
                    <a href="{{ route('modul.'.$i) }}" 
                       class="relative px-3 py-2 rounded-md text-sm font-medium transition-all duration-200 group
                       {{ request()->routeIs('modul.'.$i) ? 'bg-blue-800 text-yellow-300 shadow-inner' : 'text-blue-100 hover:bg-blue-600 hover:text-white' }}">
                        Modul {{ $i }}
                        
                        @if(request()->routeIs('modul.'.$i))
                            <span class="absolute bottom-1 left-3 right-3 h-0.5 bg-yellow-400 rounded-full"></span>
                        @endif
                    </a>
                    @endforeach
                </div>

                <div class="flex md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button" class="text-blue-100 hover:text-white focus:outline-none p-2 rounded-md hover:bg-blue-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-transition x-cloak class="md:hidden bg-blue-800 border-t border-blue-600">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-white bg-blue-900">Beranda</a>
                @foreach(range(1, 5) as $i)
                <a href="{{ route('modul.'.$i) }}" 
                   class="block px-3 py-2 rounded-md text-base font-medium hover:bg-blue-700 transition
                   {{ request()->routeIs('modul.'.$i) ? 'text-yellow-300 font-bold pl-4 border-l-4 border-yellow-300 bg-blue-900/50' : 'text-blue-100' }}">
                    Modul {{ $i }}
                </a>
                @endforeach
            </div>
        </div>
    </nav>

    <main class="flex-grow container mx-auto p-4 md:p-8 animate-[fadeIn_0.5s_ease-out]">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 py-10 border-t border-slate-800 mt-auto">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center md:text-left">
                <h3 class="text-white font-bold text-lg mb-2">Pusdiklat BPS</h3>
                <p class="text-sm text-slate-400">
                    Membangun SDM unggul untuk statistik berkualitas.
                    Microlearning Pranata Komputer Tingkat Ahli.
                </p>
            </div>
            
            <div class="text-center">
                <h4 class="text-white font-semibold mb-3">Akses Cepat</h4>
                <div class="flex flex-col space-y-2 text-sm">
                    <a href="{{ route('modul.1') }}" class="hover:text-blue-400 transition">Klasifikasi Jaringan</a>
                    <a href="{{ route('modul.4') }}" class="hover:text-blue-400 transition">Subnetting Calculator</a>
                    <a href="{{ route('modul.5') }}" class="hover:text-blue-400 transition">Studi Kasus</a>
                </div>
            </div>

            <div class="text-center md:text-right flex flex-col justify-center">
                <p class="text-sm">&copy; 2026 Pusdiklat BPS</p>
                <p class="text-xs text-slate-500 mt-1">Made with Laravel 12 & Tailwind</p>
            </div>
        </div>
    </footer>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>