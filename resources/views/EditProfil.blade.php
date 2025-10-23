@extends('layouts.layoutUtama')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-3xl mx-auto mt-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Edit Profil Karyawan</h2>

    <form action="{{ route('profil.edit') }}" method="POST" class="space-y-5">
        @csrf
        <div>
            <label class="block font-medium text-gray-700 mb-2">Nama</label>
            <input type="text" name="nama" value="{{ $user['nama'] }}" 
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700 mb-2">Username</label>
            <input type="text" name="username" value="{{ $user['username'] }}" 
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ $user['email'] }}" 
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700 mb-2">No HP</label>
            <input type="text" name="no_hp" value="{{ $user['no_hp'] }}" 
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('profil') }}" 
               class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded shadow">
               Kembali
            </a>
            <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
