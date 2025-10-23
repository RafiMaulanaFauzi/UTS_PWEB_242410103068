@extends('layouts.layoutUtama')

@section('content')
<div class="container mx-auto px-8 py-8">
    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-blue-700">Daftar Surat Karyawan</h2>
            <a href="{{ route('surat.formTambah') }}" 
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
               + Tambah Surat
            </a>
        </div>

        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-gray-700 text-left">
                    <th class="p-3">Nomor Surat</th>
                    <th class="p-3">Jenis Surat</th>
                    <th class="p-3">Tanggal</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dataSurat as $surat)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="p-3 font-semibold">{{ $surat['nomor'] }}</td>
                        <td class="p-3">{{ $surat['jenis'] }}</td>
                        <td class="p-3">{{ \Carbon\Carbon::parse($surat['tanggal'])->format('d/m/Y') }}</td>
                        <td class="p-3 text-center">
                            <a href="{{ route('surat.detail', $surat['id']) }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">Lihat</a>
                            <a href="{{ route('surat.formEdit', $surat['id']) }}" 
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Edit</a>
                            <form action="{{ route('surat.hapus', $surat['id']) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus surat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if (count($dataSurat) === 0)
            <p class="text-center text-gray-500 mt-6">Belum ada surat yang tersimpan.</p>
        @endif
    </div>
</div>
@endsection
