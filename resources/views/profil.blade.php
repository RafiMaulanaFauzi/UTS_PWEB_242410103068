@extends('layouts.layoutUtama')

@section('content')
<div class="bg-white p-6 rounded-lg shadow-md max-w-3xl mx-auto mt-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Profil Karyawan</h2>

    <div class="space-y-3 text-gray-800 text-lg">
        <p><strong>Nama:</strong> {{ $user['nama'] }}</p>
        <p><strong>Username:</strong> {{ $user['username'] }}</p>
        <p><strong>Email:</strong> {{ $user['email'] }}</p>
        <p><strong>No HP:</strong> {{ $user['no_hp'] }}</p>
    </div>

    <div class="mt-6">
        <a href="{{ route('profil.formEdit') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
           Edit Profil
        </a>
    </div>
</div>
@endsection
