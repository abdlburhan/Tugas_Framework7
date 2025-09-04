@extends('layouts.app')

@section('content')
    {{-- Container Utama dengan Padding --}}
    <div class="container mx-auto px-6 py-12">

        {{-- Bagian untuk Notifikasi Sukses atau Gagal --}}
        @if (session('success'))
            <div class="bg-green-100 dark:bg-green-900/50 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 mb-8 rounded-md shadow-md" role="alert">
                <p class="font-bold">Sukses</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 dark:bg-red-900/50 border-l-4 border-red-500 text-red-700 dark:text-red-300 p-4 mb-8 rounded-md shadow-md" role="alert">
                <p class="font-bold">Terjadi Kesalahan</p>
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- Hero Section --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
            <div class="flex flex-col md:flex-row items-center">
                
                <div class="md:w-1/2 p-8 md:p-12">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 dark:text-white leading-tight">
                        Selamat Datang, <br>
                        <span class="text-blue-500">{{ Auth::user()->name }}!</span>
                    </h1>
                    <p class="mt-4 text-lg text-gray-600 dark:text-gray-300">
                        Jelajahi ribuan koleksi buku digital kami. Temukan pengetahuan baru dan petualangan tak terbatas di ujung jarimu.
                    </p>
                    <a href="/buku" class="mt-8 inline-flex items-center space-x-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition-transform duration-200 transform hover:scale-105">
                        <span>Lihat Koleksi Buku</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

                <div class="md:w-1/2 p-8 hidden md:flex items-center justify-center">
                    <div class="w-full max-w-lg mx-auto"> {{-- max-w-lg atau max-w-xl bisa dicoba untuk ukuran yang pas --}}
                         <svg class="w-full h-auto" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 837.49963 606.99923" artist="Katerina Limpitsouni" source="https://undraw.co/">
            {{-- Bagian background dan outline buku utama (sekarang biru gelap, sebelumnya hitam) --}}
            <path d="M691.25018,146.50039h-501a9.01357,9.01357,0,0,0-9,9v296a9.01357,9.01357,0,0,0,9,9h501a9.01357,9.01357,0,0,0,9-9v-296A9.01357,9.01357,0,0,0,691.25018,146.50039Zm7,305a7.00778,7.00778,0,0,1-7,7h-501a7.00779,7.00779,0,0,1-7-7v-296a7.00778,7.00778,0,0,1,7-7h501a7.00778,7.00778,0,0,1,7,7Z" transform="translate(-181.25018 -146.50039)" fill="#2F496B"/> {{-- Warna Biru Gelap --}}
            <rect x="1" y="34" width="517" height="2" fill="#2F496B"/> {{-- Warna Biru Gelap --}}
            
            {{-- Titik-titik di kiri atas (sekarang abu-abu terang) --}}
            <circle cx="18" cy="17.5" r="5" fill="#B0BEC5"/> {{-- Warna Abu-abu terang --}}
            <circle cx="33" cy="17.5" r="5" fill="#B0BEC5"/> {{-- Warna Abu-abu terang --}}
            <circle cx="48" cy="17.5" r="5" fill="#B0BEC5"/> {{-- Warna Abu-abu terang --}}
            
            {{-- Bagian buku yang lebih besar di depan (sekarang biru utama) --}}
            <path d="M561.75018,580.00039h-242a8.50958,8.50958,0,0,1-8.5-8.5v-271a8.50958,8.50958,0,0,1,8.5-8.5h242a8.5095,8.5095,0,0,1,8.5,8.5v271A8.50951,8.50951,0,0,1,561.75018,580.00039Z" transform="translate(-181.25018 -146.50039)" fill="#3B82F6"/> {{-- Warna Biru Tailwind 500 --}}
            
            {{-- Garis-garis putih di dalam buku --}}
            <path d="M511.75018,431.00039h-142a12.5,12.5,0,0,1,0-25h142a12.5,12.5,0,0,1,0,25Z" transform="translate(-181.25018 -146.50039)" fill="#fff"/>
            <path d="M511.75018,477.50039h-142a12.5,12.5,0,0,1,0-25h142a12.5,12.5,0,0,1,0,25Z" transform="translate(-181.25018 -146.50039)" fill="#fff"/>
            <path d="M511.75018,524.50039h-142a12.5,12.5,0,1,1,0-25h142a12.5,12.5,0,0,1,0,25Z" transform="translate(-181.25018 -146.50039)" fill="#fff"/>
            <path d="M468.25018,369.50039h-55a12.5,12.5,0,0,1,0-25h55a12.5,12.5,0,0,1,0,25Z" transform="translate(-181.25018 -146.50039)" fill="#fff"/>
            
            {{-- Garis abu-abu di atas buku (sekarang abu-abu terang) --}}
            <rect x="43" y="71" width="433" height="21" rx="10.49999" fill="#B0BEC5"/> {{-- Warna Abu-abu terang --}}
            
            {{-- Bagian pena atau pensil (sekarang warna yang lebih netral) --}}
            <path d="M920.86746,622.52325a9.69085,9.69085,0,0,0,3.46541-14.45l22.582-124.97534-21.07284-.27771-15.6819,123.58442a9.74338,9.74338,0,0,0,10.70738,16.11866Z" transform="translate(-181.25018 -146.50039)" fill="#78909C"/> {{-- Warna Abu-abu netral --}}
            <polygon points="674.215 470.097 666.215 508.097 667.215 593.097 682.215 593.097 689.215 510.097 700.215 475.097 674.215 470.097" fill="#78909C"/> {{-- Warna Abu-abu netral --}}
            <polygon points="724.215 470.097 716.215 508.097 717.215 593.097 732.215 593.097 739.215 510.097 750.215 475.097 724.215 470.097" fill="#78909C"/> {{-- Warna Abu-abu netral --}}
            <path d="M843.21636,737.42459h23.64388a0,0,0,0,1,0,0v14.88687a0,0,0,0,1,0,0H828.3295a0,0,0,0,1,0,0v0A14.88685,14.88685,0,0,1,843.21636,737.42459Z" transform="translate(-146.60221 -184.16848) rotate(2.59897)" fill="#424242"/> {{-- Warna Abu-abu gelap --}}
            <path d="M893.21636,737.42459h23.64388a0,0,0,0,1,0,0v14.88687a0,0,0,0,1,0,0H878.3295a0,0,0,0,1,0,0v0A14.88685,14.88685,0,0,1,893.21636,737.42459Z" transform="translate(-146.55078 -186.43573) rotate(2.59897)" fill="#424242"/> {{-- Warna Abu-abu gelap --}}
            <circle cx="710.71476" cy="259.18017" r="24.56103" fill="#78909C"/> {{-- Warna Abu-abu netral --}}
            <path d="M946.24285,466.42958c-8.12685-12.75218-35.16614-44.52714-75.2779-18.3317,0,0,9.5,79.5-13.5,122.5,0,0,53,16,82,1,0,0-10-67,0-80a53.90371,53.90371,0,0,0,8.01289-13.72626A12.891,12.891,0,0,0,946.24285,466.42958Z" transform="translate(-181.25018 -146.50039)" fill="#CFD8DC"/> {{-- Warna Abu-abu sangat terang --}}
            <path d="M936.465,465.59788l9.81358,4.089a3.7184,3.7184,0,0,1,2.285,3.27758l.9014,21.63343-22-2Z" transform="translate(-181.25018 -146.50039)" fill="#CFD8DC"/> {{-- Warna Abu-abu sangat terang --}}
            <path d="M861.465,568.59788s-22,41-18,79l31,5,22-53-5,54,32,1s21-78,14-85Z" transform="translate(-181.25018 -146.50039)" fill="#424242"/> {{-- Warna Abu-abu gelap --}}
            <path d="M855.86746,612.52325a9.69085,9.69085,0,0,0,3.46541-14.45l22.582-124.97534-21.07284-.27771-15.6819,123.58442a9.74338,9.74338,0,0,0,10.70738,16.11866Z" transform="translate(-181.25018 -146.50039)" fill="#78909C"/> {{-- Warna Abu-abu netral --}}
            <path d="M880.465,448.59788l-9-1s-8-2-11,9-3,33-3,33l28-1Z" transform="translate(-181.25018 -146.50039)" fill="#CFD8DC"/> {{-- Warna Abu-abu sangat terang --}}
            <path d="M895.89936,417.505c.882-3.06179.62715-7.205-2.34125-8.36308-1.54665-.60341-3.27233-.12748-4.92388.04165a13.14141,13.14141,0,0,1-9.08062-2.49947c-3.0705-2.28258-4.96707-5.77162-6.768-9.14722l-2.724-5.10565a22.18019,22.18019,0,0,1-1.5455-3.327c-1.51566-4.50732.13007-9.72558,3.49911-13.08158a18.97565,18.97565,0

            </div>
        </div>

    </div>
@endsection