@extends('layouts.app')

@section('title', 'Tambah Layanan BK')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('layanan-bk.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-plus-circle mr-2 text-primary-600"></i>Tambah Layanan BK
        </h2>
    </div>
<div class="bg-white rounded-xl shadow-md p-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" id="searchInput" placeholder="Cari nama siswa..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>
            <select id="filterKelas" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k }}">{{ $k }}</option>
                @endforeach
            </select>
            <select id="filterJenis" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <option value="">Semua Jenis Layanan</option>
                <option value="Informasi">Informasi</option>
                <option value="Orientasi">Orientasi</option>
                <option value="Konseling Individu">Konseling Individu</option>
                <option value="Bimbingan Kelompok">Bimbingan Kelompok</option>
                <option value="Konseling Kelompok">Konseling Kelompok</option>
                <option value="Konsultasi">Konsultasi</option>
                <option value="Mediasi">Mediasi</option>
            </select>
        </div>
    </div>
    <!-- Form -->
    <form action="{{ route('layanan-bk.store') }}" method="POST" class="bg-white rounded-xl shadow-md p-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Tanggal -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tanggal <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>

            <!-- ✅ PILIH KELAS (BARU) -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-chalkboard mr-1 text-primary-600"></i>
                    Pilih Kelas <span class="text-red-500">*</span>
                </label>
                <select id="filterKelas" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white">
                    <option value="">-- Pilih Kelas Terlebih Dahulu --</option>
                    @foreach($daftarKelas as $kelas)
                        <option value="{{ $kelas }}">{{ $kelas }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Pilih kelas untuk menampilkan daftar siswa
                </p>
            </div>

            <!-- ✅ SEARCH NAMA SISWA (BARU) -->
            <div class="md:col-span-2" id="searchSiswaContainer" style="display: none;">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-search mr-1 text-primary-600"></i>
                    Cari Nama Siswa
                </label>
                <input type="text" id="searchNama" placeholder="Ketik nama siswa untuk mencari..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
            </div>

            <!-- ✅ PILIH SISWA (DINAMIS) -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-user mr-1 text-primary-600"></i>
                    Pilih Siswa <span class="text-red-500">*</span>
                </label>
                <select name="siswa_id" id="selectSiswa" required disabled
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-gray-100">
                    <option value="">-- Pilih Kelas Terlebih Dahulu --</option>
                </select>
                <p id="siswaCount" class="text-xs text-gray-500 mt-1"></p>
            </div>

            <!-- Jenis Layanan -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jenis Layanan <span class="text-red-500">*</span>
                </label>
                <select name="jenis_layanan" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">-- Pilih Jenis Layanan --</option>
                    @foreach($jenisLayanan as $layanan)
                        <option value="{{ $layanan }}">{{ $layanan }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Bidang Bimbingan -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Bidang Bimbingan
                </label>
                <select name="bidang_bimbingan"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">-- Pilih Bidang --</option>
                    @foreach($bidangBimbingan as $bidang)
                        <option value="{{ $bidang }}">{{ $bidang }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Keterangan -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Keterangan
                </label>
                <textarea name="keterangan" rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                          placeholder="Masukkan keterangan layanan..."></textarea>
            </div>

            <!-- Tindak Lanjut -->
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tindak Lanjut
                </label>
                <textarea name="tindak_lanjut" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                          placeholder="Masukkan rencana tindak lanjut..."></textarea>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('layanan-bk.index') }}" 
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-600 transition-all shadow-md">
                <i class="fas fa-save mr-2"></i>Simpan
            </button>
        </div>
    </form>
</div>

<!-- ✅ JAVASCRIPT UNTUK FILTER DINAMIS -->
<script>
    let allSiswaInClass = []; // Simpan semua siswa di kelas yang dipilih

    document.addEventListener('DOMContentLoaded', function() {
        const filterKelas = document.getElementById('filterKelas');
        const selectSiswa = document.getElementById('selectSiswa');
        const searchNama = document.getElementById('searchNama');
        const searchContainer = document.getElementById('searchSiswaContainer');
        const siswaCount = document.getElementById('siswaCount');

        // ✅ Saat kelas dipilih, load siswa via AJAX
        filterKelas.addEventListener('change', function() {
            const kelas = this.value;
            
            // Reset
            selectSiswa.innerHTML = '<option value="">-- Memuat data siswa... --</option>';
            selectSiswa.disabled = true;
            searchNama.value = '';
            searchContainer.style.display = 'none';
            siswaCount.textContent = '';
            allSiswaInClass = [];

            if (!kelas) {
                selectSiswa.innerHTML = '<option value="">-- Pilih Kelas Terlebih Dahulu --</option>';
                return;
            }

            // Fetch siswa dari API
            fetch(`/api/siswa-by-kelas/${encodeURIComponent(kelas)}`)
                .then(response => response.json())
                .then(data => {
                    allSiswaInClass = data;
                    
                    if (data.length === 0) {
                        selectSiswa.innerHTML = '<option value="">-- Tidak ada siswa di kelas ini --</option>';
                        selectSiswa.disabled = true;
                        siswaCount.textContent = 'Tidak ada siswa';
                        return;
                    }

                    // Tampilkan search box
                    searchContainer.style.display = 'block';
                    selectSiswa.disabled = false;
                    selectSiswa.classList.remove('bg-gray-100');
                    selectSiswa.classList.add('bg-white');

                    // Render daftar siswa
                    renderSiswa(data);
                    
                    siswaCount.textContent = `Ditemukan ${data.length} siswa di kelas ${kelas}`;
                })
                .catch(error => {
                    console.error('Error:', error);
                    selectSiswa.innerHTML = '<option value="">-- Gagal memuat data --</option>';
                    siswaCount.textContent = 'Error: ' + error.message;
                });
        });

        // ✅ Saat ketik di search box, filter siswa
        searchNama.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            
            if (!keyword) {
                renderSiswa(allSiswaInClass);
                siswaCount.textContent = `Ditemukan ${allSiswaInClass.length} siswa`;
                return;
            }

            const filtered = allSiswaInClass.filter(s => 
                s.nama.toLowerCase().includes(keyword) || 
                (s.nis && s.nis.toLowerCase().includes(keyword)) ||
                (s.student_id && s.student_id.toLowerCase().includes(keyword))
            );

            renderSiswa(filtered);
            siswaCount.textContent = `Ditemukan ${filtered.length} dari ${allSiswaInClass.length} siswa`;
        });

        // ✅ Fungsi render daftar siswa ke dropdown
        function renderSiswa(siswaList) {
            selectSiswa.innerHTML = '<option value="">-- Pilih Siswa --</option>';
            
            if (siswaList.length === 0) {
                selectSiswa.innerHTML = '<option value="">-- Tidak ada hasil pencarian --</option>';
                selectSiswa.disabled = true;
                return;
            }

            selectSiswa.disabled = false;

            siswaList.forEach(s => {
                const option = document.createElement('option');
                option.value = s.id;
                
                // Format: NIS - Nama (Student ID)
                let text = s.nama;
                if (s.nis) text = `${s.nis} - ${text}`;
                if (s.student_id) text += ` (${s.student_id})`;
                
                option.textContent = text;
                selectSiswa.appendChild(option);
            });
        }
    });
</script>
@endsection