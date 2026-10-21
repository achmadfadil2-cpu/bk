@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">
                <i class="fas fa-users mr-2 text-primary-600"></i>Data Siswa
            </h2>
            <p class="text-gray-600 text-sm mt-1">Kelola data siswa sekolah (terintegrasi Simandupa)</p>
        </div>
       <!-- GANTI INI -->
<form action="{{ route('sync.simandupa.siswa') }}" method="POST" class="inline">
    @csrf
    <button type="submit" 
            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-blue-500 text-white font-medium rounded-lg hover:from-blue-700 hover:to-blue-600 transition-all shadow-md"
            onclick="return confirm('Sinkronisasi data siswa dari Simandupa? Data yang sudah ada akan diupdate.')">
        <i class="fas fa-sync-alt mr-2"></i>Sync Simandupa
    </button>
</form>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-xl shadow-md p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Cari nama, NIS, atau NISN..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            <select id="filterGender" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Gender</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
            <select id="filterKelas" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k }}">{{ $k }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-primary-600 to-primary-500">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-medium text-white uppercase">Student ID</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-white uppercase">NIS</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-white uppercase">NISN</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-white uppercase">Nama</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-white uppercase">Kelas</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-white uppercase">L/P</th>
                        <th class="px-3 py-3 text-left text-xs font-medium text-white uppercase">No HP Ortu</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-white uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="siswaTableBody">
                    @forelse($siswas as $siswa)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 py-3 text-xs text-gray-700 font-mono">{{ $siswa->student_id ?? '-' }}</td>
                            <td class="px-3 py-3 text-xs text-gray-700 font-mono">{{ $siswa->nis ?? '-' }}</td>
                            <td class="px-3 py-3 text-xs text-gray-700 font-mono">{{ $siswa->nisn ?? '-' }}</td>
                            <td class="px-3 py-3 text-sm font-medium text-gray-900">{{ $siswa->nama }}</td>
                            <td class="px-3 py-3 text-sm text-gray-700">
                                <span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-full text-xs font-medium">
                                    {{ $siswa->kelas }}
                                </span>
                            </td>
                            <td class="px-3 py-3 text-center">
                                @if($siswa->gender)
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $siswa->gender === 'L' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                                        {{ $siswa->gender }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-sm text-gray-700">{{ $siswa->no_hp_ortu ?? '-' }}</td>
                            <td class="px-3 py-3 text-center">
                                <div class="flex justify-center gap-1">
                                    <a href="{{ route('siswas.show', $siswa) }}" 
                                       class="text-blue-600 hover:text-blue-800 p-1" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('siswas.edit', $siswa) }}" 
                                       class="text-yellow-600 hover:text-yellow-800 p-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('siswas.destroy', $siswa) }}" method="POST" 
                                          class="inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-1" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-users text-4xl mb-2 text-gray-300"></i>
                                <p>Belum ada data siswa</p>
                                <form action="{{ route('sync.simandupa.siswa') }}" method="POST" class="inline-block mt-2">
                                    @csrf
                                    <button type="submit" class="text-primary-600 hover:underline">
                                        <i class="fas fa-sync-alt mr-1"></i>Sync dari Simandupa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($siswas->hasPages())
            <div class="px-4 py-3 border-t border-gray-200">
                {{ $siswas->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    document.getElementById('searchInput')?.addEventListener('input', function() {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('#siswaTableBody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(search) ? '' : 'none';
        });
    });

    document.getElementById('filterGender')?.addEventListener('change', function() {
        const gender = this.value;
        const rows = document.querySelectorAll('#siswaTableBody tr');
        rows.forEach(row => {
            if (!gender) {
                row.style.display = '';
                return;
            }
            const cells = row.querySelectorAll('td');
            const genderCell = cells[5]?.textContent.trim();
            row.style.display = genderCell === gender ? '' : 'none';
        });
    });
</script>
@endsection