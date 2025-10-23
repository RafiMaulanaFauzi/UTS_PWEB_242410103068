@extends('layouts.layoutUtama')

@section('content')
<div class="min-h-screen bg-blue-50 py-16 px-6">
    <div class="max-w-5xl mx-auto">

        <div class="bg-white rounded-2xl shadow-lg p-10 mb-12 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mb-8 md:mb-0">
                <h2 class="text-4xl font-extrabold text-blue-700 mb-4">Selamat Datang, {{ $user['nama'] }}</h2>
                <p class="text-gray-700 mb-6 text-lg">
                    Sistem pengelolaan surat karyawan yang modern. 
                    Anda dapat membuat, mengedit, dan melihat detail surat dengan mudah.
                </p>
                <a href="{{ route('pengelolaan') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded shadow-md transition duration-200">
                   Kelola Surat Sekarang
                </a>
            </div>
            <div class="md:w-1/2 flex justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/2942/2942996.png" 
                     alt="Dashboard Surat" 
                     class="w-64 h-64 object-contain">
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-xl font-bold text-blue-700 mb-3">Fitur Utama</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>CRUD Surat lengkap (Tambah, Edit, Hapus, Lihat).</li>
                    <li>Profil dan manajemen user karyawan.</li>
                </ul>
            </div>
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <h3 class="text-xl font-bold text-blue-700 mb-3">Manfaat Sistem</h3>
                <ul class="list-disc list-inside text-gray-700 space-y-2">
                    <li>Meningkatkan efisiensi pengelolaan surat.</li>
                    <li>Mengurangi kesalahan manual dan kehilangan dokumen.</li>
                    <li>Menyediakan dashboard profesional untuk monitoring surat.</li>
                    <li>Mudah digunakan untuk semua level karyawan.</li>
                </ul>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 border border-gray-200 text-center">
            <h3 class="text-xl font-bold text-blue-700 mb-4">Statistik Sistem</h3>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="p-4 bg-blue-100 rounded-lg">
                    <div class="text-2xl font-bold text-blue-700 mb-1">120</div>
                    <div class="text-gray-700 text-sm">Surat Tersimpan</div>
                </div>
                <div class="p-4 bg-green-100 rounded-lg">
                    <div class="text-2xl font-bold text-green-700 mb-1">35</div>
                    <div class="text-gray-700 text-sm">Surat Terbaru</div>
                </div>
                <div class="p-4 bg-purple-100 rounded-lg">
                    <div class="text-2xl font-bold text-purple-700 mb-1">8</div>
                    <div class="text-gray-700 text-sm">Pegawai Terdaftar</div>
                </div>
                <div class="p-4 bg-yellow-100 rounded-lg">
                    <div class="text-2xl font-bold text-yellow-700 mb-1">25</div>
                    <div class="text-gray-700 text-sm">Surat Dihapus</div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
