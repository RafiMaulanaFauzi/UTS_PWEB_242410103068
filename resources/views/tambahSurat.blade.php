@extends('layouts.layoutUtama')

@section('content')
<div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-12">
    <h2 class="text-2xl font-bold text-green-700 mb-6">Tambah Surat Karyawan</h2>

    <form method="POST" action="{{ route('surat.tambah') }}">
        @csrf
        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Nomor Surat</label>
            <input type="text" name="nomor" class="w-full border rounded px-3 py-2" placeholder="001/SRT/2025" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Tanggal</label>
            <input type="date" name="tanggal" class="w-full border rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Jenis Surat</label>
            <input type="text" name="jenis" class="w-full border rounded px-3 py-2" placeholder="Surat Pemberitahuan" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Keterangan</label>
            <input type="text" name="keterangan" class="w-full border rounded px-3 py-2" placeholder="Ringkasan isi surat" required>
        </div>

        <div class="mb-4">
            <label class="block font-semibold text-gray-700 mb-2">Isi Surat</label>
            <textarea name="isi" class="w-full border rounded px-3 py-2" rows="5" required></textarea>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('pengelolaan') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg shadow">
                Kembali
            </a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow">
                Simpan Surat
            </button>
        </div>
    </form>
</div>
@endsection
