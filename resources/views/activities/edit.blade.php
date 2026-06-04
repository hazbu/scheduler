@extends('layouts.app')

@section('title', 'Perbarui Agenda')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-900">Perbarui Kegiatan</h2>
        <p class="text-sm text-gray-600">Lakukan perubahan pada detail kegiatan yang telah dibuat sebelumnya.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form action="{{ route('activities.update', $activity) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1" for="title">Nama / Judul Kegiatan</label>
                    <input type="text" name="title" id="title"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all @error('title') border-red-500 @enderror"
                        value="{{ old('title', $activity->title) }}" required>
                    @error('title') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1" for="description">Deskripsi Lengkap</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">{{ old('description', $activity->description) }}</textarea>
                </div>

                {{-- Waktu --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="date">Tanggal Kegiatan</label>
                        <input type="date" name="date" id="date"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            value="{{ old('date', $activity->date) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="start_time">Jam Mulai</label>
                        <input type="time" name="start_time" id="start_time"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            value="{{ old('start_time', \Illuminate\Support\Carbon::parse($activity->start_time)->format('H:i')) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1" for="end_time">Jam Selesai</label>
                        <input type="time" name="end_time" id="end_time"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all"
                            value="{{ old('end_time', \Illuminate\Support\Carbon::parse($activity->end_time)->format('H:i')) }}" required>
                    </div>
                </div>

                {{-- Status Progres --}}
                <div class="p-4 bg-blue-50 rounded-lg border border-blue-100">
                    <label class="block text-sm font-semibold text-blue-800 mb-2" for="status">Progres Kegiatan</label>
                    <select name="status" id="status" class="w-full px-4 py-2 bg-white border border-blue-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                        <option value="pending" {{ $activity->status === 'pending' ? 'selected' : '' }}>⏳ Menunggu (Pending)</option>
                        <option value="ongoing" {{ $activity->status === 'ongoing' ? 'selected' : '' }}>🔄 Sedang Berjalan (Ongoing)</option>
                        <option value="completed" {{ $activity->status === 'completed' ? 'selected' : '' }}>✅ Selesai (Completed)</option>
                        <option value="canceled" {{ $activity->status === 'canceled' ? 'selected' : '' }}>❌ Dibatalkan (Canceled)</option>
                    </select>
                    <p class="mt-2 text-xs text-blue-600 italic">* Perbarui status ini sesuai dengan kondisi real-time kegiatan.</p>
                </div>

                {{-- Actions --}}
                <div class="pt-4 flex items-center justify-end space-x-4 border-t border-gray-100">
                    <a href="{{ route('activities.index') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition">Batal</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-8 rounded-lg shadow-sm hover:shadow transition-all focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Perbarui Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
