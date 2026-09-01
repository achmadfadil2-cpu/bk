@extends('layouts.app')

@section('title', 'Detail Absensi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('absensi.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-clipboard-check mr-2 text-primary-600"></i>Detail Absensi
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-gray-800">{{ $absensi->tanggal->format('d M Y') }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Nama Siswa</p>
                <p class="font-semibold text-gray-800">{{ $absensi->siswa->nama }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Kelas</p>
                <p class="font-semibold text-gray-800">{{ $absensi->siswa->kelas }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Keterangan</p>
                @php
                    $colors = [
                        'Hadir' => 'bg-green-100 text-green-700',
                        'Sakit' => 'bg-blue-100 text-blue-700',
                        'Izin' => 'bg-yellow-100 text-yellow-700',
                        'Alpha' => 'bg-red-100 text-red-700',
                        'Terlambat' => 'bg-orange-100 text-orange-700',
                    ];
                @endphp
                <span class="px-3 py-1 text-sm rounded-full font-medium {{ $colors[$absensi->keterangan] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $absensi->keterangan }}
                </span>
            </div>
            @if($absensi->keterangan_lain)
            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                <p class="text-sm text-gray-500">Keterangan Lain</p>
                <p class="font-semibold text-gray-800">{{ $absensi->keterangan_lain }}</p>
            </div>
            @endif
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('absensi.edit', $absensi) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
        </div>
    </div>
</div>
@endsection