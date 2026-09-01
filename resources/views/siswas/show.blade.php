@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="mb-6">
        <a href="{{ route('siswas.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-user mr-2 text-primary-600"></i>Detail Siswa
        </h2>
    </div>

    <!-- Info Card -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center mb-6">
            <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ strtoupper(substr($siswa->nama, 0, 1)) }}
            </div>
            <div class="ml-4 flex-1">
                <h3 class="text-xl font-bold text-gray-800">{{ $siswa->nama }}</h3>
                <p class="text-gray-600">
                    @if($siswa->student_id)
                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-mono mr-2">{{ $siswa->student_id }}</span>
                    @endif
                    NIS: {{ $siswa->nis ?? '-' }} | Kelas: {{ $siswa->kelas }}
                    @if($siswa->gender)
                        <span class="ml-2 px-2 py-1 {{ $siswa->gender === 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }} rounded text-xs">
                            {{ $siswa->gender === 'L' ? '♂ Laki-laki' : '♀ Perempuan' }}
                        </span>
                    @endif
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('siswas.edit', $siswa) }}" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">
                    <i class="fas fa-edit mr-1"></i>Edit
                </a>
            </div>
        </div>

        <!-- Grid Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">NISN</p>
                <p class="font-semibold text-gray-800">{{ $siswa->nisn ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Jurusan</p>
                <p class="font-semibold text-gray-800">{{ $siswa->jurusan ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Tahun Masuk</p>
                <p class="font-semibold text-gray-800">{{ $siswa->entry_year ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Agama</p>
                <p class="font-semibold text-gray-800">{{ $siswa->religion ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Tempat Lahir</p>
                <p class="font-semibold text-gray-800">{{ $siswa->birth_place ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Tanggal Lahir</p>
                <p class="font-semibold text-gray-800">{{ $siswa->birth_date ? $siswa->birth_date->format('d M Y') : '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg md:col-span-3">
                <p class="text-xs text-gray-500 uppercase">Alamat</p>
                <p class="font-semibold text-gray-800">{{ $siswa->alamat ?? '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Data Orang Tua -->
    @if($siswa->parent_name || $siswa->no_hp_ortu || $siswa->parent_email)
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-bold text-primary-700 mb-4">
            <i class="fas fa-users mr-2"></i>Data Orang Tua/Wali
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Nama Orang Tua</p>
                <p class="font-semibold text-gray-800">{{ $siswa->parent_name ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Hubungan</p>
                <p class="font-semibold text-gray-800">{{ $siswa->parent_relation_label ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">No HP</p>
                <p class="font-semibold text-gray-800">{{ $siswa->no_hp_ortu ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-xs text-gray-500 uppercase">Email</p>
                <p class="font-semibold text-gray-800">{{ $siswa->parent_email ?? '-' }}</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Riwayat Layanan -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-primary-600 to-primary-500 px-6 py-4">
            <h3 class="text-white font-bold">
                <i class="fas fa-history mr-2"></i>Riwayat Layanan BK ({{ $layanan->count() }})
            </h3>
        </div>
        <div class="p-4">
            @if($layanan->count() > 0)
                <div class="space-y-3">
                    @foreach($layanan as $item)
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $item->jenis_layanan }}</p>
                                <p class="text-sm text-gray-600">{{ $item->keterangan }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $item->tanggal->format('d M Y') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada riwayat layanan</p>
            @endif
        </div>
    </div>

    <!-- Riwayat Izin -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-orange-400 px-6 py-4">
            <h3 class="text-white font-bold">
                <i class="fas fa-file-alt mr-2"></i>Riwayat Izin ({{ $izin->count() }})
            </h3>
        </div>
        <div class="p-4">
            @if($izin->count() > 0)
                <div class="space-y-3">
                    @foreach($izin as $item)
                        <div class="flex items-start p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $item->jenis_izin }}</p>
                                <p class="text-sm text-gray-600">{{ $item->alasan }}</p>
                                <span class="inline-block px-2 py-1 text-xs rounded-full mt-1
                                    {{ $item->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : 
                                       ($item->status == 'Disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $item->status }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Belum ada riwayat izin</p>
            @endif
        </div>
    </div>
</div>
@endsection