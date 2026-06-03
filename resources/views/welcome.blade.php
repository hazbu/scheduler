<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scheduler - Manajemen Kegiatan</title>
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center">
        <div class="text-center">
            <h1 class="text-5xl font-bold text-blue-600 mb-4">Scheduler</h1>
            <p class="text-xl text-gray-600 mb-8">Kelola kegiatan harian Anda dengan mudah dan efisien.</p>

            <div class="space-x-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition">Ke Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition">Login</a>
                    <a href="{{ route('register') }}" class="border-2 border-blue-600 text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-blue-50 transition">Daftar</a>
                @endauth
            </div>
        </div>

        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl px-4">
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold text-lg mb-2 text-gray-800">Catat Kegiatan</h3>
                <p class="text-gray-600">Simpan semua rencana kegiatan Anda dalam satu tempat yang terorganisir.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold text-lg mb-2 text-gray-800">Atur Waktu</h3>
                <p class="text-gray-600">Tentukan waktu mulai dan selesai untuk setiap kegiatan agar jadwal lebih teratur.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border">
                <h3 class="font-bold text-lg mb-2 text-gray-800">Pantau Status</h3>
                <p class="text-gray-600">Lacak perkembangan kegiatan Anda mulai dari pending hingga selesai.</p>
            </div>
        </div>
    </div>
</body>
</html>
