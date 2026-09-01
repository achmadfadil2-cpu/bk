@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('absensi.index') }}" class="text-primary-600 hover:text-primary-700 mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali
        </a>
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-edit mr-2 text-primary-600"></i>Edit Absensi
        </h2>
    </div>

    <form action="{{ route('absensi.update', $absensi) }}" method="POST" class="bg-white rounded-xl shadow-md p-6">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $absensi->tanggal->format('Y-m-d')) }}" required
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('tanggal') border-red-500 @enderror">
                @error('tanggal')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Siswa <span class="text-red-500">*</span></label>
                <select name="siswa_id" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('siswa_id') border-red-500 @enderror">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $siswa)
                        <option value="{{ $siswa->id }}" {{ old('siswa_id', $absensi->siswa_id) == $siswa->id ? 'selected' : '' }}>
                            {{ $siswa->nama }} ({{ $siswa->kelas }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan <span class="text-red-500">*</span></label>
                <select name="keterangan" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('keterangan') border-red-500 @enderror">
                    <option value="">-- Pilih Keterangan --</option>
                    @foreach($keterangans as $ket)
                        <option value="{{ $ket }}" {{ old('keterangan', $absensi->keterangan) == $ket ? 'selected' : '' }}>{{ $ket }}</option>
                    @endforeach
                </select>
                @error('keterangan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Keterangan Lain</label>
                <textarea name="keterangan_lain" rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 @error('keterangan_lain') border-red-500 @enderror">{{ old('keterangan_lain', $absensi->keterangan_lain) }}</textarea>
                @error('keterangan_lain')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-gray-200">
            <a href="{{ route('absensi.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-medium rounded-lg hover:from-primary-700 hover:to-primary-600 shadow-md">
                <i class="fas fa-save mr-2"></i>Update
            </button>
        </div>
    </form>
</div>
@endsection