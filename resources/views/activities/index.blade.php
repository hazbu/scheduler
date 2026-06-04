@extends('layouts.app')

@section('title', 'Daftar Agenda Kegiatan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Agenda Kegiatan</h2>
            <p class="text-gray-600 font-medium">
                {{ Auth::user()->isStaff() ? 'Kelola dan pantau status pengajuan agenda Anda.' : 'Tinjau dan konfirmasi kehadiran pada agenda staff.' }}
            </p>
        </div>
        @if(Auth::user()->isStaff())
            <a href="{{ route('activities.create') }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all transform active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Agenda Baru
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        @if($activities->isEmpty())
            <div class="py-20 text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-gray-100 text-gray-400 rounded-full mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Belum Ada Agenda</h3>
                <p class="text-gray-500 max-w-xs mx-auto mt-1">Daftar kegiatan yang diajukan akan muncul di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-6 py-4 border-b font-bold text-xs uppercase tracking-wider text-gray-500">Pembuat (Staff)</th>
                            <th class="px-6 py-4 border-b font-bold text-xs uppercase tracking-wider text-gray-500">Detail Kegiatan</th>
                            <th class="px-6 py-4 border-b font-bold text-xs uppercase tracking-wider text-gray-500">Waktu Pelaksanaan</th>
                            <th class="px-6 py-4 border-b font-bold text-xs uppercase tracking-wider text-gray-500 text-center">Konfirmasi Kepala</th>
                            <th class="px-6 py-4 border-b font-bold text-xs uppercase tracking-wider text-gray-500 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($activities as $activity)
                            <tr class="hover:bg-blue-50/30 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs mr-3">
                                            {{ substr($activity->user->name, 0, 1) }}
                                        </div>
                                        <span class="text-sm font-bold text-gray-900">{{ $activity->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-extrabold text-gray-900 group-hover:text-blue-700 transition-colors">{{ $activity->title }}</div>
                                    <div class="text-xs text-gray-500 mt-0.5 line-clamp-1 italic">{{ $activity->description ?: 'Tidak ada deskripsi' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <div class="flex items-center text-gray-900 font-medium">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($activity->date)->translatedFormat('d F Y') }}
                                    </div>
                                    <div class="flex items-center text-xs text-gray-500 mt-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($activity->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($activity->end_time)->format('H:i') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                            'accepted' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                            'rejected' => 'bg-rose-100 text-rose-700 border-rose-200',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Menunggu',
                                            'accepted' => 'Hadir',
                                            'rejected' => 'Berhalangan',
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $statusClasses[$activity->kepala_status] }}">
                                        {{ $statusLabels[$activity->kepala_status] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end space-x-3">
                                        @if(Auth::user()->isStaff() && $activity->user_id === Auth::id())
                                            <a href="{{ route('activities.edit', $activity) }}" class="p-1.5 text-blue-600 hover:bg-blue-100 rounded-lg transition" title="Edit Agenda">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('activities.destroy', $activity) }}" method="POST" onsubmit="return confirm('Hapus agenda ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-1.5 text-rose-600 hover:bg-rose-100 rounded-lg transition" title="Hapus Agenda">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif

                                        @if(Auth::user()->isKepala())
                                            @if($activity->kepala_status === 'pending')
                                                <form action="{{ route('activities.confirm', $activity) }}" method="POST" class="flex space-x-2">
                                                    @csrf
                                                    <button name="kepala_status" value="accepted" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-1.5 px-3 rounded-lg text-xs shadow-sm transition" title="Konfirmasi Hadir">
                                                        Terima
                                                    </button>
                                                    <button name="kepala_status" value="rejected" class="bg-rose-600 hover:bg-rose-700 text-white font-bold py-1.5 px-3 rounded-lg text-xs shadow-sm transition" title="Konfirmasi Tidak Hadir">
                                                        Tolak
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('activities.confirm', $activity) }}" method="POST">
                                                    @csrf
                                                    <button name="kepala_status" value="pending" class="text-xs font-bold text-gray-500 hover:text-gray-700 underline underline-offset-4 decoration-2">
                                                        Ubah Keputusan
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
