<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Perpustakaan Digital</title>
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

{{-- Latar belakang dengan gradien yang lebih menarik --}}
<body class="bg-gray-200 dark:bg-gradient-to-br dark:from-gray-900 dark:to-slate-800 flex items-center justify-center min-h-screen p-4">

    {{-- Kartu Login Utama --}}
    <div class="w-full max-w-md bg-white dark:bg-gray-800/80 dark:backdrop-blur-sm rounded-2xl shadow-2xl p-8 transform transition-all hover:scale-105 duration-300">

        {{-- Header Form --}}
        <div class="text-center mb-8">
            {{-- Ikon Gembok --}}
            <svg class="mx-auto h-12 w-auto text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 00-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
            </svg>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mt-4">Selamat Datang Kembali</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Silakan masuk untuk melanjutkan.</p>
        </div>

        {{-- Notifikasi Error atau Success --}}
        @if (session('success'))
            <div class="bg-green-500/20 border border-green-500 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-500/20 border border-red-500 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <strong class="font-bold">Gagal!</strong>
                <span class="block sm:inline">{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- Form Login --}}
        <form action="{{ route('login.post') }}" method="post" class="space-y-6">
            @csrf
            {{-- Input Email --}}
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Email</label>
                <input type="email" id="email" name="email" required
                       class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                       placeholder="anda@email.com">
            </div>

            {{-- Input Password --}}
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                <input type="password" id="password" name="password" required
                       class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                       placeholder="••••••••">
            </div>
            
            {{-- Tombol Login dan Link Register --}}
            <div>
                <button type="submit"
                        class="w-full text-white font-bold py-3 px-4 rounded-lg bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-600 hover:to-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transform hover:scale-105 transition-transform duration-200">
                    Login
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('register') }}"
                   class="inline-block align-baseline font-medium text-sm text-blue-500 hover:text-blue-400">
                    Belum punya akun? Daftar sekarang
                </a>
            </div>
        </form>
    </div>

</body>

</html>