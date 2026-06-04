@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh]">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100 p-10 transition-all hover:shadow-2xl">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-2">Daftar Akun</h2>
            <p class="text-gray-500 text-sm">Bergabunglah untuk mulai mengelola jadwal kegiatan.</p>
        </div>

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-y-5">
                {{-- Nama --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="name">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm" placeholder="Masukkan nama Anda" value="{{ old('name') }}" required>
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="email">Alamat Email</label>
                    <input type="email" name="email" id="email" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm @error('email') border-red-500 @enderror" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                    @error('email') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
                </div>

                {{-- Role Selection --}}
                <div class="p-4 bg-gray-50 rounded-xl border border-gray-200">
                    <label class="block text-sm font-bold text-gray-800 mb-3 text-center" for="role">Pilih Peran Anda</label>
                    <div class="flex justify-center space-x-4">
                        <label class="relative flex-1 cursor-pointer">
                            <input type="radio" name="role" value="staff" class="peer hidden" checked>
                            <div class="w-full text-center py-2 px-3 rounded-lg border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition-all hover:bg-gray-100">
                                <span class="text-sm font-bold block">Staff</span>
                                <span class="text-[10px] opacity-75">Buat Agenda</span>
                            </div>
                        </label>
                        <label class="relative flex-1 cursor-pointer">
                            <input type="radio" name="role" value="kepala" class="peer hidden">
                            <div class="w-full text-center py-2 px-3 rounded-lg border-2 border-gray-200 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition-all hover:bg-gray-100">
                                <span class="text-sm font-bold block">Kepala</span>
                                <span class="text-[10px] opacity-75">Konfirmasi</span>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Password --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="password">Password</label>
                        <input type="password" name="password" id="password" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm" placeholder="••••••••" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5" for="password_confirmation">Konfirmasi</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all shadow-sm" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transition-all focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transform active:scale-[0.98] mt-4">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <p class="mt-8 text-center text-sm text-gray-600 font-medium">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 underline decoration-2 underline-offset-4 transition-all">Masuk ke sistem</a>
        </p>
    </div>
</div>
@endsection
