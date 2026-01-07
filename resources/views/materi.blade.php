@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-xl shadow-md overflow-hidden">
    <div class="p-8">
        <div class="uppercase tracking-wide text-sm text-indigo-500 font-semibold">Modul 1</div>
        <h2 class="block mt-1 text-2xl leading-tight font-medium text-black">Konsep Dasar & Klasifikasi Jaringan</h2>
        
        <div class="mt-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2">Apa itu Jaringan Komputer?</h3>
            <p class="text-gray-600">
                [cite_start]Jaringan komputer adalah sekumpulan perangkat yang saling terhubung untuk berbagi sumber daya (sharing resources), media komunikasi, dan integrasi data[cite: 1402]. [cite_start]Tujuannya adalah membawa informasi secara tepat tanpa kesalahan dari pengirim (transmitter) ke penerima (receiver)[cite: 1401].
            </p>
        </div>

        <div class="mt-8 space-y-4">
            <h3 class="text-xl font-bold text-gray-800">Klasifikasi Berdasarkan Jangkauan</h3>
            
            <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                <h4 class="font-bold">1. PAN (Personal Area Network)</h4>
                <p class="text-sm mt-1">Jaringan jarak sangat dekat (6-9 meter). [cite_start]Contoh: Menghubungkan Laptop dengan HP via Bluetooth atau USB[cite: 1423, 1428].</p>
            </div>

            <div class="bg-green-50 p-4 rounded-lg border-l-4 border-green-500">
                <h4 class="font-bold">2. LAN (Local Area Network)</h4>
                <p class="text-sm mt-1">Mencakup wilayah kecil seperti gedung, kantor, atau kampus (10-300 meter). [cite_start]Biasanya menggunakan teknologi Ethernet (kabel) atau Wi-Fi (wireless)[cite: 1432, 1447].</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500">
                <h4 class="font-bold">3. MAN (Metropolitan Area Network)</h4>
                <p class="text-sm mt-1">Menghubungkan antar kantor dalam satu kota (10-50 km). [cite_start]Merupakan gabungan dari beberapa LAN dengan transfer data kecepatan tinggi[cite: 1468, 1469].</p>
            </div>

            <div class="bg-red-50 p-4 rounded-lg border-l-4 border-red-500">
                <h4 class="font-bold">4. WAN (Wide Area Network)</h4>
                <p class="text-sm mt-1">Mencakup negara atau benua. [cite_start]Menggunakan satelit atau kabel serat optik bawah laut[cite: 1486, 1488].</p>
            </div>
        </div>

        <div class="mt-10 flex justify-end">
            <a href="/modul/2" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                Lanjut ke Modul 2: Perangkat Keras &rarr;
            </a>
        </div>
    </div>
</div>
@endsection