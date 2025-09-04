<nav class="bg-white dark:bg-gray-800 shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-6">
        <div class="flex justify-between items-center py-3">
            
            <a href="/home" class="flex items-center space-x-3">
                <svg class="h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span class="text-xl font-bold text-gray-1000 dark:text-white">Perpustakaan</span>
            </a>

            <div class="flex items-center space-x-4">
                {{-- Link Home dengan penanda aktif --}}
                <a href="/home" 
                   class="py-2 px-4 rounded-lg font-medium text-gray-600 dark:text-gray-300 transition-colors duration-200 
                          {{ request()->is('home*') ? 'bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                   Home
                </a>

                {{-- Link Buku dengan penanda aktif --}}
                <a href="/buku" 
                   class="py-2 px-4 rounded-lg font-medium text-gray-600 dark:text-gray-300 transition-colors duration-200
                          {{ request()->is('buku*') ? 'bg-blue-100 dark:bg-blue-900/50 text-blue-600 dark:text-blue-300' : 'hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                   Buku
                </a>
                
                {{-- Form untuk tombol Logout --}}
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-lg transition-colors duration-200">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>