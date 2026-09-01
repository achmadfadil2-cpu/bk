@extends('layouts.app')

@section('title', 'Izin Siswa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-file-alt mr-2 text-primary-600"></i>Izin Siswa
            </h2>
            <p class="text-gray-600 text-sm mt-1">Kelola permohonan izin siswa</p>
        </div>
        <a href="{{ route('izin-siswa.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-600 transition-all shadow-md">
            <i class="fas fa-plus mr-2"></i>Tambah Izin
        </a>
    </div>

    <!-- Filter Status -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('izin-siswa.index') }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ !request('status') ? 'bg-primary-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua
            </a>
            <a href="{{ route('izin-siswa.index', ['status' => 'Pending']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'Pending' ? 'bg-yellow-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Pending
            </a>
            <a href="{{ route('izin-siswa.index', ['status' => 'Disetujui']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'Disetujui' ? 'bg-green-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Disetujui
            </a>
            <a href="{{ route('izin-siswa.index', ['status' => 'Ditolak']) }}" class="px-4 py-2 rounded-lg text-sm font-medium {{ request('status') == 'Ditolak' ? 'bg-red-500 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Ditolak
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-primary-600 to-primary-500">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Jenis Izin</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Jam</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-white uppercase">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-white uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($izins as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $item->tanggal->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $item->siswa->nama }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-full text-xs">{{ $item->siswa->kelas }}</span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $item->jenis_izin }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                {{ $item->jam_keluar ? 'Jam ke-' . $item->jam_keluar : '-' }} - {{ $item->jam_pulang ? 'Jam ke-' . $item->jam_pulang : '-' }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="px-3 py-1 text-xs rounded-full font-medium
                                    {{ $item->status == 'Pending' ? 'bg-yellow-100 text-yellow-700' : 
                                       ($item->status == 'Disetujui' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-2">
                                    @if($item->status == 'Pending')
                                        <form action="{{ route('izin-siswa.approve', $item) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-green-600 hover:text-green-800 p-1" title="Setujui"><i class="fas fa-check"></i></button>
                                        </form>
                                        <form action="{{ route('izin-siswa.reject', $item) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-800 p-1" title="Tolak"><i class="fas fa-times"></i></button>
                                        </form>
                                    @endif
                                    <a href="{{ route('izin-siswa.show', $item) }}" class="text-blue-600 hover:text-blue-800 p-1"><i class="fas fa-eye"></i></a>
                                    <form action="{{ route('izin-siswa.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-1"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-file-alt text-4xl mb-2 text-gray-300"></i>
                                <p>Belum ada data izin</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($izins->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">{{ $izins->links() }}</div>
        @endif
    </div>
</div>
@endsection