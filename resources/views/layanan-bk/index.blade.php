@extends('layouts.app')

@section('title', 'Layanan BK')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-hands-helping mr-2 text-primary-600"></i>Layanan BK
            </h2>
            <p class="text-gray-600 text-sm mt-1">Kelola layanan bimbingan dan konseling siswa</p>
        </div>
        <a href="{{ route('layanan-bk.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-600 transition-all shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah Layanan
        </a>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" placeholder="Cari nama siswa..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Jenis Layanan</option>
                <option value="Informasi">Informasi</option>
                <option value="Konseling Individu">Konseling Individu</option>
                <option value="Bimbingan Kelompok">Bimbingan Kelompok</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-primary-600 to-primary-500">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Jenis Layanan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Bidang</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-white uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($layanan as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">
                                {{ $item->tanggal->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $item->siswa->nama }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $item->siswa->kelas }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-full text-xs">
                                    {{ $item->jenis_layanan }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $item->bidang_bimbingan ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('layanan-bk.show', $item) }}" 
                                       class="text-blue-600 hover:text-blue-800 p-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('layanan-bk.edit', $item) }}" 
                                       class="text-yellow-600 hover:text-yellow-800 p-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('layanan-bk.destroy', $item) }}" method="POST" 
                                          class="inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-1">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                                <p>Belum ada data layanan BK</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($layanan->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $layanan->links() }}
            </div>
        @endif
    </div>
</div>
@endsection