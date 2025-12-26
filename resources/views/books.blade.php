@extends('app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filter -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Filter</h3>

                <!-- Category Filter -->
                <div class="mb-6">
                    <h4 class="font-semibold text-gray-700 mb-3 flex items-center justify-between cursor-pointer">
                        <span>Kategori</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </h4>
                    <div class="space-y-2">
                        @foreach($categories as $category)
                        <label class="flex items-center">
                            <input type="checkbox"
                                name="category[]"
                                value="{{ $category->id }}"
                                class="category-filter w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600">{{ $category->name }}</span>
                            <span class="ml-auto text-xs text-gray-400">({{ $category->books_count }})</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Format Filter -->
                <div class="mb-6 pt-6 border-t">
                    <h4 class="font-semibold text-gray-700 mb-3">Format</h4>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox"
                                name="format[]"
                                value="PDF"
                                class="format-filter w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600">PDF</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox"
                                name="format[]"
                                value="EPUB"
                                class="format-filter w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600">EPUB</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox"
                                name="format[]"
                                value="MOBI"
                                class="format-filter w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600">MOBI</span>
                        </label>
                    </div>
                </div>

                <!-- Language Filter -->
                <div class="mb-6 pt-6 border-t">
                    <h4 class="font-semibold text-gray-700 mb-3">Bahasa</h4>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox"
                                name="language[]"
                                value="id"
                                class="language-filter w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600">Indonesia</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox"
                                name="language[]"
                                value="en"
                                class="language-filter w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-sm text-gray-600">English</span>
                        </label>
                    </div>
                </div>

                <button id="resetFilter" class="w-full py-2 px-4 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors text-sm font-medium">
                    Reset Filter
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <!-- Header & Sort -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Semua Buku</h1>
                        <p id="bookCountInfo" class="text-gray-600 mt-1"></p>
                    </div>
                    <div class="flex items-center gap-3">
                        <label class="text-sm text-gray-600">Urutkan:</label>
                        <select id="sortSelect" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200">
                            <option value="latest">Terbaru</option>
                            <option value="oldest">Terlama</option>
                            <option value="most_downloaded">Paling Banyak Didownload</option>
                            <option value="most_viewed">Paling Banyak Dilihat</option>
                            <option value="highest_rated">Rating Tertinggi</option>
                        </select>
                        <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                            <button id="gridBtn" onclick="toggleView('grid')" class="px-3 py-2 bg-primary-500 text-white hover:bg-primary-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </button>
                            <button id="listBtn" onclick="toggleView('list')" class="px-3 py-2 bg-white text-gray-600 hover:bg-gray-50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-6">
                <div class="relative">
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Cari judul buku atau nama penulis..."
                        class="w-full px-4 py-3 pl-12 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition-all">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <button id="clearSearch" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600 hidden">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Books Grid -->
            <div id="booksContainer" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">

            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                <nav id="paginationContainer" class="flex items-center gap-2">

                </nav>
            </div>
        </main>
    </div>
</div>


@endsection

@push('scripts')
<script>
    let isGridView = true;
    let currentPage = 1;
    let isLoading = false;

    // Get color gradient based on category
    function getCategoryGradient(categoryName) {
        const gradients = {
            'Pemrograman': 'from-blue-400 to-blue-600',
            'Web Development': 'from-purple-400 to-purple-600',
            'Mobile Development': 'from-green-400 to-green-600',
            'Data Science': 'from-yellow-400 to-yellow-600',
            'Desain': 'from-pink-400 to-pink-600',
            'Bisnis & Marketing': 'from-red-400 to-red-600',
            'Pengembangan Diri': 'from-cyan-400 to-cyan-600',
            'Lainnya': 'from-gray-400 to-gray-600'
        };
        return gradients[categoryName] || 'from-indigo-400 to-indigo-600';
    }

    function toggleView(viewType) {
        isGridView = viewType === 'grid';
        const booksContainer = document.getElementById('booksContainer');
        const gridBtn = document.getElementById('gridBtn');
        const listBtn = document.getElementById('listBtn');

        if (isGridView) {
            booksContainer.className = 'grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6';
            gridBtn.className = 'px-3 py-2 bg-primary-500 text-white hover:bg-primary-600 transition-colors';
            listBtn.className = 'px-3 py-2 bg-white text-gray-600 hover:bg-gray-50 transition-colors';
        } else {
            booksContainer.className = 'flex flex-col gap-4';
            gridBtn.className = 'px-3 py-2 bg-white text-gray-600 hover:bg-gray-50 transition-colors';
            listBtn.className = 'px-3 py-2 bg-primary-500 text-white hover:bg-primary-600 transition-colors';
        }

        loadBooks();
    }

    function getFilters() {
        const categories = Array.from(document.querySelectorAll('.category-filter:checked')).map(el => el.value);
        const formats = Array.from(document.querySelectorAll('.format-filter:checked')).map(el => el.value);
        const languages = Array.from(document.querySelectorAll('.language-filter:checked')).map(el => el.value);
        const sort = document.getElementById('sortSelect').value;
        const search = document.getElementById('searchInput').value.trim(); // Tambahkan ini

        return {
            categories,
            formats,
            languages,
            sort,
            search
        };
    }

    async function loadBooks(page = 1) {
        if (isLoading) return;
        isLoading = true;

        const filters = getFilters();
        const params = new URLSearchParams({
            page: page,
            sort: filters.sort
        });

        if (filters.search) {
            params.append('search', filters.search);
        }

        filters.categories.forEach(cat => params.append('category[]', cat));
        filters.formats.forEach(fmt => params.append('format[]', fmt));
        filters.languages.forEach(lang => params.append('language[]', lang));

        try {
            const response = await fetch(`/books?${params.toString()}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();
            currentPage = data.pagination.current_page;

            renderBooks(data.books);
            renderPagination(data.pagination);
            updateBookCount(data.pagination);

        } catch (error) {
            console.error('Error loading books:', error);
        } finally {
            isLoading = false;
        }
    }

    function renderBooks(books) {
        const booksContainer = document.getElementById('booksContainer');

        if (books.length === 0) {
            booksContainer.innerHTML = `
            <div class="col-span-full text-center py-12">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <p class="text-gray-500 text-lg font-medium">Tidak ada buku ditemukan</p>
                <p class="text-gray-400 text-sm mt-2">Coba ubah filter atau kata kunci pencarian Anda</p>
            </div>
        `;
            return;
        }

        if (isGridView) {
            // GRID VIEW
            booksContainer.innerHTML = books.map(book => {
                // Cek apakah ada cover image
                const coverHtml = book.cover_image_path ?
                    `<div class="aspect-[3/4] overflow-hidden rounded-t-lg">
                    <img src="/storage/${book.cover_image_path}" 
                         alt="${book.title}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                   </div>` :
                    `<div class="aspect-[3/4] bg-gradient-to-br ${getCategoryGradient(book.category.name)} rounded-t-lg flex items-center justify-center text-white p-4">
                    <div class="text-center">
                        <svg class="w-16 h-16 mx-auto mb-2 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                        </svg>
                        <p class="text-xs font-semibold">${book.category.name}</p>
                    </div>
                   </div>`;

                return `
                <a href="/books/${book.slug}" class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 cursor-pointer group overflow-hidden">
                    ${coverHtml}
                    <div class="p-3">
                        <h3 class="font-semibold text-sm text-gray-800 line-clamp-2 mb-1 group-hover:text-primary-600 transition-colors">
                            ${book.title}
                        </h3>
                        <p class="text-xs text-gray-500 mb-2 line-clamp-1">${book.author}</p>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-600 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                ${book.download_count.toLocaleString()}
                            </span>
                            <span class="px-2 py-1 bg-primary-100 text-primary-700 rounded-full font-medium">
                                ${book.file_type}
                            </span>
                        </div>
                    </div>
                </a>
            `;
            }).join('');
        } else {
            // LIST VIEW
            booksContainer.innerHTML = books.map(book => {
                // Cek apakah ada cover image
                const coverHtml = book.cover_image_path ?
                    `<div class="w-24 h-32 flex-shrink-0 overflow-hidden rounded-lg">
                    <img src="/storage/${book.cover_image_path}" 
                         alt="${book.title}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                   </div>` :
                    `<div class="w-24 h-32 flex-shrink-0 bg-gradient-to-br ${getCategoryGradient(book.category.name)} rounded-lg flex items-center justify-center text-white">
                    <svg class="w-12 h-12 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                    </svg>
                   </div>`;

                // Format file size
                const fileSizeMB = (book.file_size / 1024).toFixed(2);

                // Format rating (jika ada)
                const ratingHtml = book.rating > 0 ?
                    `<div class="flex items-center gap-1 text-yellow-500">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                    <span class="text-sm font-medium">${book.rating}</span>
                    <span class="text-xs text-gray-500">(${book.review_count})</span>
                   </div>` :
                    '';

                return `
                <a href="/books/${book.slug}" class="bg-white rounded-lg shadow-md hover:shadow-xl transition-all duration-300 cursor-pointer group p-4 block">
                    <div class="flex gap-4">
                        ${coverHtml}
                        <div class="flex-1 flex flex-col justify-between min-w-0">
                            <div>
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <h3 class="font-semibold text-lg text-gray-800 group-hover:text-primary-600 transition-colors line-clamp-2">
                                        ${book.title}
                                    </h3>
                                    ${book.is_featured ? '<span class="flex-shrink-0 px-2 py-1 bg-yellow-100 text-yellow-700 text-xs rounded-full font-medium">Featured</span>' : ''}
                                </div>
                                <p class="text-sm text-gray-600 mb-2">Oleh <span class="font-medium">${book.author}</span></p>
                                <div class="flex flex-wrap items-center gap-2 mb-3">
                                    <span class="inline-flex items-center gap-1 text-xs px-3 py-1 bg-gray-100 text-gray-700 rounded-full">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        ${book.category.name}
                                    </span>
                                    ${book.pages ? `<span class="text-xs text-gray-500">${book.pages} halaman</span>` : ''}
                                    ${book.publish_year ? `<span class="text-xs text-gray-500">Terbit ${book.publish_year}</span>` : ''}
                                </div>
                                <p class="text-sm text-gray-600 line-clamp-2">
                                    ${book.description || 'Tidak ada deskripsi'}
                                </p>
                            </div>
                            <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100">
                                <div class="flex items-center gap-4 text-sm text-gray-600">
                                    <span class="flex items-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        ${book.download_count.toLocaleString()}
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        ${book.view_count.toLocaleString()}
                                    </span>
                                    ${ratingHtml}
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs text-gray-500">${fileSizeMB} MB</span>
                                    <span class="px-3 py-1 bg-primary-100 text-primary-700 rounded-full font-medium text-sm">
                                        ${book.file_type}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            `;
            }).join('');
        }
    }

    function renderPagination(pagination) {
        const paginationContainer = document.getElementById('paginationContainer');
        const {
            current_page,
            last_page
        } = pagination;
        let pages = [];

        // Previous button
        pages.push(`
        <button onclick="goToPage(${current_page - 1})" 
            class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors ${current_page === 1 ? 'opacity-50 cursor-not-allowed' : ''}"
            ${current_page === 1 ? 'disabled' : ''}>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>
    `);

        // Page numbers
        for (let i = 1; i <= last_page; i++) {
            if (i === 1 || i === last_page || (i >= current_page - 1 && i <= current_page + 1)) {
                const isActive = i === current_page;
                pages.push(`
                <button onclick="goToPage(${i})" 
                    class="px-4 py-2 ${isActive ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-gray-100'} rounded-lg transition-colors font-medium">
                    ${i}
                </button>
            `);
            } else if (i === current_page - 2 || i === current_page + 2) {
                pages.push('<span class="px-3 py-2 text-gray-500">...</span>');
            }
        }

        // Next button
        pages.push(`
        <button onclick="goToPage(${current_page + 1})" 
            class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors ${current_page === last_page ? 'opacity-50 cursor-not-allowed' : ''}"
            ${current_page === last_page ? 'disabled' : ''}>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>
    `);

        paginationContainer.innerHTML = pages.join('');
    }

    function updateBookCount(pagination) {
        const {
            current_page,
            per_page,
            total
        } = pagination;
        const start = (current_page - 1) * per_page + 1;
        const end = Math.min(current_page * per_page, total);
        document.getElementById('bookCountInfo').textContent = `Menampilkan buku ${start}-${end} dari ${total} buku`;
    }

    function goToPage(page) {
        loadBooks(page);
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', () => {
        loadBooks();

        // Filter change listeners
        document.querySelectorAll('.category-filter, .format-filter, .language-filter').forEach(checkbox => {
            checkbox.addEventListener('change', () => loadBooks(1));
        });

        // Sort change listener
        document.getElementById('sortSelect').addEventListener('change', () => loadBooks(1));

        // Search input listener dengan debounce
        let searchTimeout;
        const searchInput = document.getElementById('searchInput');
        const clearSearch = document.getElementById('clearSearch');

        searchInput.addEventListener('input', (e) => {
            clearTimeout(searchTimeout);

            // Show/hide clear button
            if (e.target.value.trim()) {
                clearSearch.classList.remove('hidden');
            } else {
                clearSearch.classList.add('hidden');
            }

            // Debounce search - tunggu 500ms setelah user berhenti mengetik
            searchTimeout = setTimeout(() => {
                loadBooks(1);
            }, 500);
        });

        // Clear search button
        clearSearch.addEventListener('click', () => {
            searchInput.value = '';
            clearSearch.classList.add('hidden');
            loadBooks(1);
        });

        // Reset filter
        document.getElementById('resetFilter').addEventListener('click', () => {
            document.querySelectorAll('.category-filter, .format-filter, .language-filter').forEach(cb => cb.checked = false);
            document.getElementById('sortSelect').value = 'latest';
            searchInput.value = ''; // Tambahkan ini
            clearSearch.classList.add('hidden'); // Tambahkan ini
            loadBooks(1);
        });
    });
</script>
@endpush