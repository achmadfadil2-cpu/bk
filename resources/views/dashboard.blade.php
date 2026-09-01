@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="gradient-bg rounded-2xl p-6 text-white shadow-lg">
        <h2 class="text-2xl md:text-3xl font-bold mb-2">Selamat Datang di Sistem BK</h2>
        <p class="text-primary-100">Kelola layanan bimbingan konseling dengan mudah dan efisien</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-primary-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Total Siswa</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $data['total_siswa'] }}</p>
                </div>
                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-primary-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Layanan Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $data['layanan_hari_ini'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-hands-helping text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Buku Tamu</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $data['buku_tamu_hari_ini'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-book text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm mb-1">Izin Pending</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $data['izin_pending'] }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-clock text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Layanan Terbaru -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-primary-600 to-primary-500 px-6 py-4">
                <h3 class="text-white font-bold text-lg">
                    <i class="fas fa-history mr-2"></i>Layanan Terbaru
                </h3>
            </div>
            <div class="p-4">
                @if($layanan_terbaru->count() > 0)
                    <div class="space-y-3">
                        @foreach($layanan_terbaru as $layanan)
                            <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-primary-50 transition-colors">
                                <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-primary-600"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="font-semibold text-gray-800">{{ $layanan->siswa->nama }}</p>
                                    <p class="text-sm text-gray-600">{{ $layanan->jenis_layanan }}</p>
                                    <p class="text-xs text-gray-500">{{ $layanan->tanggal->format('d M Y') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada data layanan</p>
                @endif
            </div>
        </div>

        <!-- Izin Terbaru -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-orange-500 to-orange-400 px-6 py-4">
                <h3 class="text-white font-bold text-lg">
                    <i class="fas fa-file-alt mr-2"></i>Izin Terbaru
                </h3>
            </div>
            <div class="p-4">
                @if($izin_terbaru->count() > 0)
                    <div class="space-y-3">
                        @foreach($izin_terbaru as $izin)
                            <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-orange-50 transition-colors">
                                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-file-alt text-orange-600"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="font-semibold text-gray-800">{{ $izin->siswa->nama }}</p>
                                    <p class="text-sm text-gray-600">{{ $izin->jenis_izin }}</p>
                                    <span class="inline-block px-2 py-1 text-xs rounded-full 
                                        {{ $izin->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : 
                                           ($izin->status == 'Disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                        {{ $izin->status }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada data izin</p>
                @endif
            </div>
        </div>
    </div>
<!-- Tambahkan setelah stats cards yang sudah ada -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Card yang sudah ada... -->
    
    <!-- Tambahan: Absensi Hari Ini -->
    <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Absensi Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $data['absensi_hari_ini'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-clipboard-check text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Tambahan: Terlambat -->
    <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">Terlambat Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $data['terlambat_hari_ini'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan section Siswa Terlambat -->
@if(isset($siswaTerlambat) && $siswaTerlambat->count() > 0)
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="bg-gradient-to-r from-orange-500 to-orange-400 px-6 py-4">
        <h3 class="text-white font-bold">
            <i class="fas fa-exclamation-triangle mr-2"></i>Siswa Terlambat Minggu Ini
        </h3>
    </div>
    <div class="p-4">
        <div class="space-y-3">
            @foreach($siswaTerlambat as $item)
                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-orange-600"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-semibold text-gray-800">{{ $item['nama'] }}</p>
                            <p class="text-sm text-gray-600">{{ $item['kelas'] }}</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-orange-500 text-white rounded-full text-sm font-bold">
                        {{ $item['total'] }}x
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">
            <i class="fas fa-bolt mr-2 text-primary-600"></i>Aksi Cepat
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('layanan-bk.create') }}" class="flex flex-col items-center p-4 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors">
                <i class="fas fa-plus-circle text-3xl text-primary-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-700 text-center">Tambah Layanan</span>
            </a>
            <a href="{{ route('siswas.create') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-user-plus text-3xl text-blue-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-700 text-center">Tambah Siswa</span>
            </a>
            <a href="{{ route('buku-tamu-ortu.create') }}" class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                <i class="fas fa-book-open text-3xl text-yellow-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-700 text-center">Buku Tamu</span>
            </a>
            <a href="{{ route('izin-siswa.create') }}" class="flex flex-col items-center p-4 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors">
                <i class="fas fa-file-signature text-3xl text-orange-600 mb-2"></i>
                <span class="text-sm font-medium text-gray-700 text-center">Izin Siswa</span>
            </a>
        </div>
    </div>
</div>
@endsection