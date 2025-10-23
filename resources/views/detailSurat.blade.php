@extends('layouts.layoutUtama')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-12">
    <h2 class="text-3xl font-bold text-blue-700 mb-4">Surat Karyawan</h2>
    <p class="text-gray-600 mb-6">{{ $surat['jenis'] }}</p>

    <div class="mb-4">
        <p><strong>Nomor:</strong> {{ $surat['nomor'] }}</p>
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($surat['tanggal'])->format('d F Y') }}</p>
        <p><strong>Keterangan:</strong> {{ $surat['keterangan'] }}</p>
    </div>

    <div class="mb-8 whitespace-pre-line text-gray-800">{{ $surat['isi'] }}</div>

    <div class="flex justify-end mb-6">
        <div class="text-right">
            <p class="font-semibold">{{ $surat['pegawai'] }}</p>
            <p class="text-sm text-gray-600">{{ $surat['jabatan'] }}</p>
        </div>
    </div>

    <div class="flex justify-between">
        <a href="{{ route('pengelolaan') }}" class="text-blue-600 hover:underline">← Kembali ke Daftar Surat</a>
        <div class="flex space-x-2">
            <a href="{{ route('surat.formEdit', $surat['id']) }}"
               class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Edit</a>
            <form action="{{ route('surat.hapus', $surat['id']) }}" method="POST" class="inline">
                @csrf
                 @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded"
                        onclick="return confirm('Yakin hapus surat ini?')">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
