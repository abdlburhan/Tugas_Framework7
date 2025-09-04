<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registrasi | Perpustakaan Digital</title>
    {{-- Memuat Tailwind CSS dari CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Menambahkan font kustom dari Google Fonts untuk tampilan yang lebih baik */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

{{-- Latar belakang dengan gradien yang sama seperti halaman login --}}
<body class="bg-gray-200 dark:bg-gradient-to-br dark:from-gray-900 dark:to-slate-800 flex items-center justify-center min-h-screen p-4">

    {{-- Kartu Registrasi Utama --}}
    <div class="w-full max-w-md bg-white dark:bg-gray-800/80 dark:backdrop-blur-sm rounded-2xl shadow-2xl p-8 transition-all duration-300">

        {{-- Header Form --}}
        <div class="text-center mb-8">
            {{-- Ikon User Plus --}}
            <svg class="mx-auto h-12 w-auto text-cyan-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.5 21h-5.25a12.318 12.318 0 01-2.25-1.765z" />
            </svg>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mt-4">Buat Akun Baru</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Isi data di bawah untuk mendaftar.</p>
        </div>

        {{-- Notifikasi Error --}}
        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Registrasi --}}
        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            {{-- Input Nama --}}
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                <input type="text" id="name" name="name" required
                       class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-cyan-500 focus:border-cyan-500 transition duration-200"
                       placeholder="Nama Anda">
            </div>

            {{-- Input Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" required
                       class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-cyan-500 focus:border-cyan-500 transition duration-200"
                       placeholder="anda@email.com">
            </div>

            {{-- Input Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                <input type="password" id="password" name="password" required
                       class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-cyan-500 focus:border-cyan-500 transition duration-200"
                       placeholder="••••••••">
            </div>

            {{-- Input Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-cyan-500 focus:border-cyan-500 transition duration-200"
                       placeholder="••••••••">
            </div>

            {{-- Tombol Daftar dan Link Login --}}
            <div class="pt-4">
                <button type="submit"
                        class="w-full text-white font-bold py-3 px-4 rounded-lg bg-gradient-to-r from-teal-500 to-cyan-500 hover:from-teal-600 hover:to-cyan-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-cyan-500 transform hover:scale-105 transition-transform duration-200">
                    Daftar
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('login') }}"
                   class="inline-block align-baseline font-medium text-sm text-cyan-500 hover:text-cyan-400">
                    Sudah punya akun? Masuk di sini
                </a>
            </div>
        </form>
    </div>

</body>
</html>