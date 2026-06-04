@extends('layouts.app')

@section('title', 'Buat Agenda Baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900">Buat Agenda Kegiatan</h2>
        <p class="text-sm text-gray-600">Isi detail kegiatan di bawah ini untuk diajukan konfirmasi kehadirannya kepada Kepala.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('activities.store') }}" method="POST">
            @csrf
            <div class="space-y-6">
                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1" for="title">Nama / Judul Kegiatan</label>
                    <input type="text" name="title" id="title"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('title') border-red-500 @enderror"
                        placeholder="Contoh: Rapat Koordinasi Mingguan" value="{{ old('title') }}" required>
                    @error('title') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1" for="description">Deskripsi Lengkap (Opsional)</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                        placeholder="Tuliskan detail agenda atau catatan tambahan...">{{ old('description') }}</textarea>
                </div>

                {{-- Waktu --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="date">Tanggal Kegiatan</label>
                        <input type="date" name="date" id="date"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            value="{{ old('date', date('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="start_time">Jam Mulai</label>
                        <input type="time" name="start_time" id="start_time"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            value="{{ old('start_time') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="end_time">Jam Selesai</label>
                        <input type="time" name="end_time" id="end_time"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            value="{{ old('end_time') }}" required>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="pt-4 flex items-center justify-end space-x-4 border-t border-gray-100">
                    <a href="{{ route('activities.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-lg shadow-sm hover:shadow transition-all focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Simpan & Ajukan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
