@extends('app')

@section('content')
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center space-x-2 text-sm text-gray-600">
            <a href="/" class="hover:text-primary-600">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="/books" class="hover:text-primary-600">Buku</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="/books?category={{ $book->category_id }}" class="hover:text-primary-600">{{ $book->category->name }}</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-800 font-medium line-clamp-1">{{ $book->title }}</span>
        </div>
    </div>
</div>

<section class="py-8">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="md:col-span-1">
                <div class="sticky top-24">
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <!-- Cover Image -->
                        @if($book->cover_image_path)
                        <div class="aspect-[3/4] overflow-hidden rounded-lg mb-4">
                            <img src="{{ asset('storage/' . $book->cover_image_path) }}"
                                alt="{{ $book->title }}"
                                class="w-full h-full object-cover">
                        </div>
                        @else
                        <div class="aspect-[3/4] bg-gradient-to-br {{ getCategoryGradient($book->category->name) }} rounded-lg flex items-center justify-center text-white mb-4">
                            <div class="text-center p-8">
                                <svg class="w-24 h-24 mx-auto mb-4 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                                </svg>
                                <p class="font-semibold text-lg">{{ $book->category->name }}</p>
                            </div>
                        </div>
                        @endif

                        <!-- Warning & Info Kredit -->
                        @auth
                        @if(Auth::user()->free_downloads_remaining <= 0 && Auth::id() !==$book->uploader_id)
                            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-3">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-yellow-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    <div>
                                        <p class="text-sm text-yellow-800 font-medium">Kredit download Anda habis!</p>
                                        <p class="text-sm text-yellow-700 mt-1">
                                            <a href="{{ route('books.create') }}" class="underline font-semibold hover:text-yellow-900">Upload buku</a> untuk mendapatkan kredit tambahan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @elseif(Auth::user()->free_downloads_remaining > 0 && Auth::id() !== $book->uploader_id)
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-3">
                                <p class="text-sm text-blue-800">
                                    <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="font-semibold">{{ Auth::user()->free_downloads_remaining }} kredit</span> download tersisa
                                </p>
                            </div>
                            @endif
                            @endauth

                            <!-- Download Button -->
                            @auth
                            @if(Auth::user()->free_downloads_remaining > 0 || Auth::id() === $book->uploader_id)
                            <a href="{{ route('books.download', $book->slug) }}"
                                class="w-full py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-semibold flex items-center justify-center space-x-2 mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>Download Buku @if(Auth::id() === $book->uploader_id)<span class="text-xs">(Gratis)</span>@endif</span>
                            </a>
                            @else
                            <a href="{{ route('books.create') }}"
                                class="w-full py-3 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors font-semibold flex items-center justify-center space-x-2 mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                <span>Upload Buku untuk Download</span>
                            </a>
                            @endif
                            @else
                            <a href="{{ route('login') }}"
                                class="w-full py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors font-semibold flex items-center justify-center space-x-2 mb-3">
                                <span>Login untuk Download</span>
                            </a>
                            @endauth

                            <!-- Book Info -->
                            <div class="border-t pt-4 space-y-3">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Total Download</span>
                                    <span class="font-semibold text-gray-800">{{ number_format($book->download_count) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Dilihat</span>
                                    <span class="font-semibold text-gray-800">{{ number_format($book->view_count) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Format</span>
                                    <span class="px-2 py-1 bg-primary-100 text-primary-700 rounded text-xs font-semibold">{{ $book->file_type }}</span>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Ukuran File</span>
                                    <span class="font-semibold text-gray-800">{{ number_format($book->file_size / 1024, 2) }} MB</span>
                                </div>
                                @if($book->pages)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Halaman</span>
                                    <span class="font-semibold text-gray-800">{{ number_format($book->pages) }}</span>
                                </div>
                                @endif
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Bahasa</span>
                                    <span class="font-semibold text-gray-800">{{ $book->language_name }}</span>
                                </div>
                                @if($book->publish_year)
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Tahun Terbit</span>
                                    <span class="font-semibold text-gray-800">{{ $book->publish_year }}</span>
                                </div>
                                @endif
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-gray-600">Diunggah</span>
                                    <span class="font-semibold text-gray-800">{{ $book->created_at->format('d M Y') }}</span>
                                </div>
                            </div>

                            <!-- Share Buttons -->
                            <div class="border-t mt-4 pt-4">
                                <p class="text-sm text-gray-600 mb-3 font-medium">Bagikan Buku Ini:</p>
                                <div class="flex space-x-2">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                        target="_blank"
                                        class="flex-1 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
                                        <svg class="w-5 h-5 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                        </svg>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($book->title) }}"
                                        target="_blank"
                                        class="flex-1 py-2 bg-sky-500 text-white rounded hover:bg-sky-600 transition-colors">
                                        <svg class="w-5 h-5 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                        </svg>
                                    </a>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($book->title . ' - ' . url()->current()) }}"
                                        target="_blank"
                                        class="flex-1 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition-colors">
                                        <svg class="w-5 h-5 mx-auto" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $book->title }}</h1>
                    <div class="flex items-center space-x-4 text-sm text-gray-600 mb-3">
                        <a href="/profile/{{ $book->uploader->username }}" class="flex items-center space-x-2 hover:text-primary-600">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($book->uploader->username) }}&background=22c55e&color=fff"
                                alt="{{ $book->uploader->username }}"
                                class="w-8 h-8 rounded-full">
                            <span class="font-medium">{{ $book->uploader->username }}</span>
                        </a>
                        <span>•</span>
                        <span>{{ $book->created_at->format('d F Y') }}</span>
                        <span>•</span>
                        <span>{{ $book->author }}</span>
                    </div>

                    @if($book->rating > 0)
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="flex text-yellow-400">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <=floor($book->rating))
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                                @else
                                <svg class="w-5 h-5 fill-current text-gray-300" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                </svg>
                                @endif
                                @endfor
                        </div>
                        <span class="text-gray-600 font-medium">{{ number_format($book->rating, 1) }}</span>
                        <span class="text-gray-500">({{ $book->review_count }} ulasan)</span>
                    </div>
                    @endif

                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-medium">
                            {{ $book->category->name }}
                        </span>
                        @if($book->publish_year)
                        <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-medium">
                            {{ $book->publish_year }}
                        </span>
                        @endif
                        @if($book->language)
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                            {{ $book->language_name }}
                        </span>
                        @endif
                        @if($book->is_featured)
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-sm font-medium">
                            ⭐ Featured
                        </span>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md mb-6">
                    <div class="border-b">
                        <div class="flex space-x-8 px-6">
                            <button class="tab-btn py-4 border-b-2 border-primary-500 text-primary-600 font-semibold" data-tab="deskripsi">Deskripsi</button>
                            <!-- <button class="tab-btn py-4 border-b-2 border-transparent text-gray-600 hover:text-primary-600 font-semibold" data-tab="daftar-isi">Daftar Isi</button>
                            <button class="tab-btn py-4 border-b-2 border-transparent text-gray-600 hover:text-primary-600 font-semibold" data-tab="ulasan">Ulasan (128)</button> -->
                        </div>
                    </div>
                    <div class="p-6">
                        <div id="tab-deskripsi" class="tab-content">
                            <h3 class="text-xl font-bold text-gray-800 mb-4">Tentang Buku Ini</h3>
                            <div class="prose max-w-none text-gray-700 leading-relaxed space-y-4">
                                {!! nl2br(e($book->description)) !!}
                            </div>

                            <!-- @if($book->pages || $book->publisher || $book->isbn)
                            <div class="mt-6 pt-6 border-t">
                                <h4 class="text-lg font-semibold text-gray-800 mb-3">Detail Buku:</h4>
                                <div class="grid md:grid-cols-2 gap-4">
                                    @if($book->publisher)
                                    <div>
                                        <span class="text-sm text-gray-600">Penerbit:</span>
                                        <p class="font-medium text-gray-800">{{ $book->publisher }}</p>
                                    </div>
                                    @endif
                                    @if($book->isbn)
                                    <div>
                                        <span class="text-sm text-gray-600">ISBN:</span>
                                        <p class="font-medium text-gray-800">{{ $book->isbn }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endif -->
                        </div>
                        <div id="tab-daftar-isi" class="tab-content hidden">
                            <h3 class="text-xl font-bold text-gray-800 mb-4">Daftar Isi</h3>
                            <div class="space-y-3">
                                <div class="border-l-4 border-primary-500 pl-4 py-2">
                                    <h4 class="font-semibold text-gray-800">Bab 1: Pengenalan Laravel</h4>
                                    <p class="text-sm text-gray-600 mt-1">Sejarah Laravel, Kelebihan Framework, Instalasi dan Setup</p>
                                </div>
                                <div class="border-l-4 border-primary-500 pl-4 py-2">
                                    <h4 class="font-semibold text-gray-800">Bab 2: Routing dan Controllers</h4>
                                    <p class="text-sm text-gray-600 mt-1">Basic Routing, Route Parameters, Resource Controllers</p>
                                </div>
                                <div class="border-l-4 border-primary-500 pl-4 py-2">
                                    <h4 class="font-semibold text-gray-800">Bab 3: Views dan Blade Template</h4>
                                    <p class="text-sm text-gray-600 mt-1">Blade Syntax, Layouts, Components</p>
                                </div>
                                <div class="border-l-4 border-primary-500 pl-4 py-2">
                                    <h4 class="font-semibold text-gray-800">Bab 4: Database dan Eloquent ORM</h4>
                                    <p class="text-sm text-gray-600 mt-1">Migrations, Models, Relationships</p>
                                </div>
                                <div class="border-l-4 border-primary-500 pl-4 py-2">
                                    <h4 class="font-semibold text-gray-800">Bab 5: Authentication & API</h4>
                                    <p class="text-sm text-gray-600 mt-1">Laravel Breeze, RESTful API, Testing</p>
                                </div>
                            </div>
                        </div>
                        <div id="tab-ulasan" class="tab-content hidden">
                            <h3 class="text-xl font-bold text-gray-800 mb-4">Ulasan Pengguna</h3>
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="text-center">
                                    <div class="text-5xl font-bold text-gray-800 mb-2">4.0</div>
                                    <div class="flex justify-center text-yellow-400 mb-2">
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <svg class="w-6 h-6 fill-current text-gray-300" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                    </div>
                                    <p class="text-gray-600">Berdasarkan 128 ulasan</p>
                                </div>
                            </div>
                            <div class="space-y-6">
                                <div class="border-b pb-6">
                                    <div class="flex items-start space-x-4">
                                        <img src="https://ui-avatars.com/api/?name=Sarah+Wilson&background=3b82f6&color=fff" alt="User" class="w-12 h-12 rounded-full">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <h4 class="font-semibold text-gray-800">Sarah Wilson</h4>
                                                <span class="text-sm text-gray-500">2 hari lalu</span>
                                            </div>
                                            <div class="flex text-yellow-400 text-sm mb-2">
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                                </svg>
                                            </div>
                                            <p class="text-gray-700 leading-relaxed">Buku yang sangat bagus untuk pemula! Penjelasannya detail dan mudah dipahami. Highly recommended!</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Buku Terkait</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @forelse($relatedBooks as $related)
                        <a href="{{ route('books.show', $related->slug) }}" class="group cursor-pointer">
                            @if($related->cover_image_path)
                            <div class="aspect-[3/4] overflow-hidden rounded-lg mb-2">
                                <img src="{{ asset('storage/' . $related->cover_image_path) }}"
                                    alt="{{ $related->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            </div>
                            @else
                            <div class="aspect-[3/4] bg-gradient-to-br {{ getCategoryGradient($related->category->name) }} rounded-lg flex items-center justify-center text-white mb-2">
                                <svg class="w-12 h-12 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                                </svg>
                            </div>
                            @endif
                            <h4 class="font-semibold text-sm text-gray-800 group-hover:text-primary-600 line-clamp-2">
                                {{ $related->title }}
                            </h4>
                            <p class="text-xs text-gray-500 mt-1">{{ $related->author }}</p>
                        </a>
                        @empty
                        <div class="col-span-full text-center py-8 text-gray-500">
                            Tidak ada buku terkait
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const userMenuButton = document.getElementById('userMenuButton');
    const userMenuDropdown = document.getElementById('userMenuDropdown');

    userMenuButton.addEventListener('click', () => {
        userMenuDropdown.classList.toggle('hidden');
    });

    document.addEventListener('click', (e) => {
        if (!userMenuButton.contains(e.target) && !userMenuDropdown.contains(e.target)) {
            userMenuDropdown.classList.add('hidden');
        }
    });

    const tabButtons = document.querySelectorAll('.tab-btn');
    const tabContents = document.querySelectorAll('.tab-content');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const tabName = btn.getAttribute('data-tab');

            tabButtons.forEach(b => {
                b.classList.remove('border-primary-500', 'text-primary-600');
                b.classList.add('border-transparent', 'text-gray-600');
            });

            btn.classList.remove('border-transparent', 'text-gray-600');
            btn.classList.add('border-primary-500', 'text-primary-600');

            tabContents.forEach(content => {
                content.classList.add('hidden');
            });

            document.getElementById(`tab-${tabName}`).classList.remove('hidden');
        });
    });

    const bookmarkBtn = document.getElementById('bookmarkBtn');
    let isBookmarked = false;

    bookmarkBtn.addEventListener('click', () => {
        isBookmarked = !isBookmarked;

        if (isBookmarked) {
            bookmarkBtn.classList.remove('bg-white', 'border-primary-500', 'text-primary-600');
            bookmarkBtn.classList.add('bg-primary-500', 'text-white');
            bookmarkBtn.querySelector('span').textContent = 'Tersimpan';
        } else {
            bookmarkBtn.classList.remove('bg-primary-500', 'text-white');
            bookmarkBtn.classList.add('bg-white', 'border-primary-500', 'text-primary-600');
            bookmarkBtn.querySelector('span').textContent = 'Simpan ke Daftar Bacaan';
        }
    });
</script>
@endpush