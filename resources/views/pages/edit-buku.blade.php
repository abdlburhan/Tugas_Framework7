@extends('layouts.app')

@section('content')
    {{-- Container utama dengan padding yang konsisten --}}
    <div class="container mx-auto px-6 py-8">

        {{-- Header: Judul dan Tombol Kembali --}}
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white flex items-center space-x-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit Buku</span>
            </h1>
            <a href="/buku" class="inline-flex items-center space-x-2 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>
        
        {{-- Form Card dengan styling yang modern --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8">
            <form action="/update-buku/{{$buku->id}}" method="post" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Input Judul --}}
                <div>
                    <label for="judul" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul</label>
                    <input type="text" name="judul" id="judul" value="{{$buku->judul}}" required
                           class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                           placeholder="Contoh: Pemrograman Web Lanjutan">
                </div>

                {{-- Input Pengarang --}}
                <div>
                    <label for="pengarang" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pengarang</label>
                    <input type="text" name="pengarang" id="pengarang" value="{{$buku->pengarang}}" required
                           class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                           placeholder="Contoh: John Doe">
                </div>

                {{-- Input Penerbit --}}
                <div>
                    <label for="penerbit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" value="{{$buku->penerbit}}" required
                           class="block w-full px-4 py-3 bg-gray-100 dark:bg-gray-700 border-2 border-transparent rounded-lg text-gray-800 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                           placeholder="Contoh: Tech Books Publishing">
                </div>

                {{-- Tombol Aksi --}}
                <div class="pt-4 flex justify-end">
                    <button type="submit" class="inline-flex items-center space-x-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition-transform duration-200 transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection