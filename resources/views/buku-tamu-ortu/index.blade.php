@extends('layouts.app')

@section('title', 'Buku Tamu Orang Tua')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-book mr-2 text-primary-600"></i>Buku Tamu Orang Tua
            </h2>
            <p class="text-gray-600 text-sm mt-1">Catatan kunjungan orang tua siswa</p>
        </div>
        <a href="{{ route('buku-tamu-ortu.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-600 transition-all shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah Tamu
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-primary-600 to-primary-500">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Nama Ortu</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Keperluan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-white uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($bukuTamu as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $item->tanggal->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->nama_ortu }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $item->siswa->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-full text-xs">{{ $item->siswa->kelas ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ Str::limit($item->keperluan, 30) }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('buku-tamu-ortu.show', $item) }}" class="text-blue-600 hover:text-blue-800 p-1"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('buku-tamu-ortu.edit', $item) }}" class="text-yellow-600 hover:text-yellow-800 p-1"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('buku-tamu-ortu.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-1"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-book text-4xl mb-2 text-gray-300"></i>
                                <p>Belum ada data buku tamu</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bukuTamu->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">{{ $bukuTamu->links() }}</div>
        @endif
    </div>
</div>
@endsection