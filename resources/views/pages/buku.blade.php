@extends('layouts.app')

@section('content')
    {{-- Container utama dengan padding vertikal yang dikurangi --}}
    {{-- Perubahan di sini: py-12 (jarak atas-bawah besar) diubah menjadi py-8 (jarak sedang) --}}
    <div class="container mx-auto px-6 py-8">

        {{-- Header: Judul dan Tombol Tambah --}}
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Koleksi Buku</h1>
            <a href="/tambah-buku" class="inline-flex items-center space-x-2 bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-lg transition-transform duration-200 transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Buku</span>
            </a>
        </div>

        {{-- Kontainer Tabel dengan Shadow dan Border Radius --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700/50">
                    <tr>
                        {{-- Perubahan di sini: text-xs (sangat kecil) diubah menjadi text-sm (kecil) --}}
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Judul Buku</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Pengarang</th>
                        <th scope="col" class="px-6 py-4 text-left text-sm font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Penerbit</th>
                        <th scope="col" class="px-6 py-4 text-right text-sm font-semibold text-gray-500 dark:text-gray-300 uppercase tracking-wider">Opsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($data as $buku)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            {{-- Perubahan di sini: text-sm (kecil) diubah menjadi text-base (ukuran normal) --}}
                            <td class="px-6 py-4 whitespace-nowrap text-base font-semibold text-gray-900 dark:text-white">{{ $buku->judul }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-base text-gray-600 dark:text-gray-300">{{ $buku->pengarang }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-base text-gray-600 dark:text-gray-300">{{ $buku->penerbit }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-base font-medium">
                                <div class="flex items-center justify-end space-x-4">
                                    <a href="/edit-buku/{{ $buku->id }}" class="flex items-center space-x-1 text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                          <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>
                                    <form action="/hapus-buku/{{ $buku->id }}" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="flex items-center space-x-1 text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                              <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                      <path stroke-linecap="round" stroke-linejoin="round" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z" />
                                    </svg>
                                    <p class="text-lg text-gray-500 dark:text-gray-400">Belum ada buku yang ditambahkan.</p>
                                    <p class="text-sm text-gray-400 dark:text-gray-500">Klik tombol "Tambah Buku" untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection