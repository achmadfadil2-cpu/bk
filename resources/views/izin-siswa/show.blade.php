@extends('layouts.app')

@section('title', 'Detail Izin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('izin-siswa.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-file-alt mr-2 text-primary-600"></i>Detail Izin Siswa
        </h2>
    </div>

    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-800">Informasi Izin</h3>
            <span class="px-4 py-2 text-sm rounded-full font-medium
                {{ $izinSiswa->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : 
                   ($izinSiswa->status == 'Disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                {{ $izinSiswa->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->tanggal->format('d M Y') }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Nama Siswa</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->siswa->nama }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Kelas</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->siswa->kelas }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Jenis Izin</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->jenis_izin }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Jam Keluar</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->jam_keluar ? 'Jam ke-' . $izinSiswa->jam_keluar : '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Jam Pulang</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->jam_pulang ? 'Jam ke-' . $izinSiswa->jam_pulang : '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg md:col-span-2">
                <p class="text-sm text-gray-500">Alasan</p>
                <p class="font-semibold text-gray-800">{{ $izinSiswa->alasan }}</p>
            </div>
        </div>

        @if($izinSiswa->status == 'Pending')
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <form action="{{ route('izin-siswa.approve', $izinSiswa) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600">
                    <i class="fas fa-check mr-2"></i>Setujui
                </button>
            </form>
            <form action="{{ route('izin-siswa.reject', $izinSiswa) }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">
                    <i class="fas fa-times mr-2"></i>Tolak
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection