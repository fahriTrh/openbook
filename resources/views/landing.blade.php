@extends('app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-primary-50 to-primary-100 py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Komunitas Berbagi Ebook Gratis
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                Dapatkan 3 buku gratis saat mendaftar! Bagikan 1 buku untuk download 1 buku lainnya.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/login" class="px-8 py-3 bg-primary-500 text-white rounded-full hover:bg-primary-600 transition-colors font-semibold text-lg shadow-lg">
                    Mulai Sekarang
                </a>
                <a href="/#cara-kerja" class="px-8 py-3 bg-white text-primary-600 rounded-full hover:bg-gray-50 transition-colors font-semibold text-lg border-2 border-primary-500">
                    Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-8 bg-white border-b">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-3xl font-bold text-primary-600">
                    {{ number_format($stats['books']) }}
                </div>
                <div class="text-gray-600 mt-1">Buku Tersedia</div>
            </div>
            <div>
                <div class="text-3xl font-bold text-primary-600">
                    {{ number_format($stats['users']) }}
                </div>
                <div class="text-gray-600 mt-1">Anggota Aktif</div>

            </div>
            <div>
                <div class="text-3xl font-bold text-primary-600">
                    {{ number_format($stats['downloads']) }}
                </div>
                <div class="text-gray-600 mt-1">Total Download</div>

            </div>
            <div>
                <div class="text-3xl font-bold text-primary-600">
                    {{ number_format($stats['new_books']) }}
                </div>
                <div class="text-gray-600 mt-1">Buku Baru Bulan Ini</div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Books Section -->
<section class="py-12">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Buku Paling Populer</h2>
            <a href="/books" class="text-primary-600 hover:text-primary-700 font-medium">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @foreach ($popularBooks as $book)
            <a href="{{ route('books.show', $book->slug) }}" class="bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow group">
                <div class="aspect-[3/4] rounded-t-lg overflow-hidden">

                    @if ($book->cover_image_path)
                    <!-- COVER IMAGE -->
                    <img
                        src="{{ asset('storage/' . $book->cover_image_path) }}"
                        alt="{{ $book->title }}"
                        class="w-full h-full object-cover"
                        loading="lazy">
                    @else
                    <!-- FALLBACK CATEGORY -->
                    <div class="w-full h-full flex items-center justify-center text-white p-4"
                        style="background-color: {{ $book->category->color ?? '#3B82F6' }}">
                        <div class="text-center">
                            <div class="text-3xl mb-1">
                                {{ $book->category->icon ?? '📘' }}
                            </div>
                            <p class="text-xs font-semibold">
                                {{ $book->category->name }}
                            </p>
                        </div>
                    </div>
                    @endif

                </div>


                <div class="p-3">
                    <h3 class="font-semibold text-sm line-clamp-2 mb-1 group-hover:text-primary-600">
                        {{ $book->title }}
                    </h3>
                    <p class="text-xs text-gray-500 mb-2">
                        {{ $book->author }}
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="text-xs text-gray-600 flex">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            <span>
                                {{ number_format($book->download_count) }}
                            </span>
                        </div>
                        <span class="text-xs px-2 py-1 bg-primary-100 text-primary-700 rounded-full">
                            {{ $book->file_type }}
                        </span>
                    </div>
                </div>
            </a>
            @endforeach

        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-800 mb-8">Kategori Populer</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach ($categories as $category)
            <div class="p-6 rounded-lg hover:bg-opacity-80 transition text-center"
                style="background-color: {{ $category->color }}20">
                <div class="font-semibold text-gray-700">
                    {{ $category->name }}
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    {{ number_format($category->books_count) }} buku
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>



<!-- How It Works Section -->
<section id="cara-kerja" class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-800 mb-12 text-center">Cara Kerja</h2>
        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-primary-600">1</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Daftar & Dapatkan 3 Buku Gratis</h3>
                <p class="text-gray-600">Buat akun dan langsung dapatkan akses untuk mendownload 3 buku pilihan Anda secara gratis.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-primary-600">2</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Upload 1 Buku</h3>
                <p class="text-gray-600">Bagikan buku dari koleksi Anda dengan mengunggahnya ke platform kami.</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-2xl font-bold text-primary-600">3</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Download 1 Buku Lagi</h3>
                <p class="text-gray-600">Setiap kali Anda berbagi 1 buku, Anda mendapat akses untuk mendownload 1 buku lainnya.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-br from-primary-500 to-primary-600">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Bergabung dengan Komunitas?</h2>
        <p class="text-xl text-primary-50 mb-8 max-w-2xl mx-auto">
            Ribuan anggota sudah berbagi dan mendapatkan buku gratis. Jadilah bagian dari komunitas kami!
        </p>
        <a href="/login" class="px-8 py-4 bg-white text-primary-600 rounded-full hover:bg-gray-50 transition-colors font-semibold text-lg shadow-xl">
            Daftar Sekarang - Gratis!
        </a>
    </div>
</section>
@endsection