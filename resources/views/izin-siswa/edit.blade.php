@extends('layouts.app')

@section('title', 'Edit Izin')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('izin-siswa.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-edit mr-2 text-primary-600"></i>Edit Izin Siswa
        </h2>
    </div>

    <form action="{{ route('izin-siswa.update', $izinSiswa) }}" method="POST" class="bg-white rounded-xl shadow-md p-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $izinSiswa->tanggal->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('tanggal') border-red-500 @enderror">
                @error('tanggal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Siswa <span class="text-red-500">*</span></label>
                <select name="siswa_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('siswa_id') border-red-500 @enderror">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ old('siswa_id', $izinSiswa->siswa_id) == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->kelas }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Izin <span class="text-red-500">*</span></label>
                <select name="jenis_izin" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('jenis_izin') border-red-500 @enderror">
                    <option value="">-- Pilih Jenis Izin --</option>
                    @foreach($jenisIzin as $izin)
                        <option value="{{ $izin }}" {{ old('jenis_izin', $izinSiswa->jenis_izin) == $izin ? 'selected' : '' }}>{{ $izin }}</option>
                    @endforeach
                </select>
                @error('jenis_izin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('status') border-red-500 @enderror">
                    <option value="Pending" {{ old('status', $izinSiswa->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Disetujui" {{ old('status', $izinSiswa->status) == 'Disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="Ditolak" {{ old('status', $izinSiswa->status) == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @error('status')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jam Keluar (1-8)</label>
                    <input type="number" name="jam_keluar" min="1" max="8" value="{{ old('jam_keluar', $izinSiswa->jam_keluar) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('jam_keluar') border-red-500 @enderror">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jam Pulang (1-8)</label>
                    <input type="number" name="jam_pulang" min="1" max="8" value="{{ old('jam_pulang', $izinSiswa->jam_pulang) }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('jam_pulang') border-red-500 @enderror">
                </div>
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan <span class="text-red-500">*</span></label>
                <textarea name="alasan" rows="4" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('alasan') border-red-500 @enderror">{{ old('alasan', $izinSiswa->alasan) }}</textarea>
                @error('alasan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('izin-siswa.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-600 shadow-md">
                <i class="fas fa-save mr-2"></i>Update
            </button>
        </div>
    </form>
</div>
@endsection