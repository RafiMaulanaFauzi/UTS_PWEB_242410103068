@extends('layouts.layoutUtama')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-12">
    <h2 class="text-2xl font-bold text-yellow-600 mb-6">Edit Surat Karyawan</h2>

    <form method="POST" action="{{ route('surat.edit', $surat['id']) }}">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Nomor Surat</label>
            <input type="text" name="nomor" value="{{ $surat['nomor'] }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Tanggal</label>
            <input type="date" name="tanggal" value="{{ $surat['tanggal'] }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Jenis Surat</label>
            <input type="text" name="jenis" value="{{ $surat['jenis'] }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Keterangan</label>
            <input type="text" name="keterangan" value="{{ $surat['keterangan'] }}" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Isi Surat</label>
            <textarea name="isi" class="w-full border rounded px-3 py-2" rows="5" required>{{ $surat['isi'] }}</textarea>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('pengelolaan') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg shadow">
                Kembali
            </a>
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-lg shadow">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
