@extends('layouts.app')

@section('title', 'Detail Buku Tamu')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('buku-tamu-ortu.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-book mr-2 text-primary-600"></i>Detail Buku Tamu
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->tanggal->format('d M Y') }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Nama Orang Tua</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->nama_ortu }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">No HP</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->no_hp ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Nama Siswa</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->siswa->nama ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Kelas Siswa</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->siswa->kelas ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Keperluan</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->keperluan }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                <p class="text-sm text-gray-500">Alamat</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->alamat }}</p>
            </div>
            @if($bukuTamuOrtu->catatan)
            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                <p class="text-sm text-gray-500">Catatan</p>
                <p class="font-semibold text-gray-800">{{ $bukuTamuOrtu->catatan }}</p>
            </div>
            @endif
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('buku-tamu-ortu.edit', $bukuTamuOrtu) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
        </div>
    </div>
</div>
@endsection