@extends('app')

@section('content')
<!-- Breadcrumb -->
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center space-x-2 text-sm text-gray-600">
            <a href="/" class="hover:text-primary-600">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-800 font-medium">Profile {{ $user->username }}</span>
        </div>
    </div>
</div>

<!-- Profile Header -->
<section class="py-8 bg-gradient-to-br from-primary-50 to-white">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-lg shadow-md p-8">
            <div class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-6">
                <!-- Avatar -->
                <div class="relative">
                    <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->username) . '&background=22c55e&color=fff&size=150' }}" 
                         alt="{{ $user->username }}" 
                         class="w-32 h-32 rounded-full border-4 border-primary-100">
                </div>

                <!-- User Info -->
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h1 class="text-3xl font-bold text-gray-800">{{ $user->full_name }}</h1>
                        @if($user->status === 'active')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                            ✓ Aktif
                        </span>
                        @endif
                    </div>
                    <p class="text-gray-600 mb-3">{{ '@' . $user->username }}</p>
                    
                    <!-- Stats -->
                    <div class="flex flex-wrap gap-6 text-sm">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-primary-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                            <span class="text-gray-700"><span class="font-bold text-gray-900">{{ $totalBooks }}</span> Buku Diupload</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-gray-700"><span class="font-bold text-gray-900">{{ number_format($totalViews) }}</span> Total Views</span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-gray-700"><span class="font-bold text-gray-900">{{ number_format($totalDownloads) }}</span> Total Download</span>
                        </div>
                    </div>

                    @if($isOwnProfile)
                    <div class="mt-4 flex items-center space-x-2 text-sm">
                        <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-gray-700">Download Credits: <span class="font-bold text-purple-900">{{ $user->free_downloads_remaining + $user->earned_downloads }}</span> tersisa</span>
                        <span class="text-gray-500">{{ $user->free_downloads_remaining }} gratis</span>
                    </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                @if($isOwnProfile)
                <div class="flex flex-col space-y-2">
                    <a href="/upload" class="px-6 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-semibold text-center flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Upload Buku</span>
                    </a>
                </div>
                @endif
            </div>

            <!-- Member Since -->
            <div class="mt-6 pt-6 border-t flex items-center justify-between text-sm text-gray-600">
                <span>Bergabung sejak {{ $user->created_at->format('d F Y') }}</span>
                @if($user->last_login_at && $user->last_login_at instanceof \Carbon\Carbon)
                <span>Terakhir online: {{ $user->last_login_at->diffForHumans() }}</span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Books Section -->
<section class="py-8">
    <div class="container mx-auto px-4">
        <!-- Filter Tabs -->
        <div class="bg-white rounded-lg shadow-md mb-6">
            <div class="border-b">
                <div class="flex space-x-6 px-6">
                    <button class="filter-tab py-4 border-b-2 border-primary-500 text-primary-600 font-semibold" data-filter="all">
                        Semua Buku ({{ $totalBooks }})
                    </button>
                    <button class="filter-tab py-4 border-b-2 border-transparent text-gray-600 hover:text-primary-600 font-semibold" data-filter="popular">
                        Populer
                    </button>
                    <button class="filter-tab py-4 border-b-2 border-transparent text-gray-600 hover:text-primary-600 font-semibold" data-filter="recent">
                        Terbaru
                    </button>
                </div>
            </div>

            <!-- Search & Sort -->
            <div class="p-4 border-b flex flex-col sm:flex-row gap-4">
                <div class="flex-1 relative">
                    <input type="text" id="searchBooks" placeholder="Cari buku..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <select id="sortBooks" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="recent">Terbaru</option>
                    <option value="popular">Paling Populer</option>
                    <option value="title">Judul A-Z</option>
                    <option value="downloads">Paling Banyak Download</option>
                </select>
            </div>
        </div>

        <!-- Books Grid -->
        <div id="booksGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($books as $book)
            <div class="book-card bg-white rounded-lg shadow-md hover:shadow-xl transition-all overflow-hidden group" data-title="{{ strtolower($book->title) }}" data-downloads="{{ $book->download_count }}" data-date="{{ $book->created_at->timestamp }}">
                <a href="{{ route('books.show', $book->slug) }}" class="block">
                    <!-- Cover -->
                    @if($book->cover_image_path)
                    <div class="aspect-[3/4] overflow-hidden">
                        <img src="{{ asset('storage/' . $book->cover_image_path) }}" 
                             alt="{{ $book->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    @else
                    <div class="aspect-[3/4] bg-gradient-to-br {{ getCategoryGradient($book->category->name) }} flex items-center justify-center text-white">
                        <div class="text-center p-6">
                            <svg class="w-16 h-16 mx-auto mb-3 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                            <p class="font-semibold text-sm">{{ $book->category->name }}</p>
                        </div>
                    </div>
                    @endif
                </a>

                <div class="p-4">
                    <a href="{{ route('books.show', $book->slug) }}">
                        <h3 class="font-bold text-gray-800 group-hover:text-primary-600 line-clamp-2 mb-2 transition-colors">
                            {{ $book->title }}
                        </h3>
                    </a>
                    <p class="text-sm text-gray-600 mb-3">{{ $book->author }}</p>

                    <!-- Stats -->
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                        <div class="flex items-center space-x-3">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                </svg>
                                {{ number_format($book->view_count) }}
                            </span>
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                                {{ number_format($book->download_count) }}
                            </span>
                        </div>
                        @if($book->rating > 0)
                        <span class="flex items-center text-yellow-500">
                            <svg class="w-4 h-4 mr-1 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                            </svg>
                            {{ number_format($book->rating, 1) }}
                        </span>
                        @endif
                    </div>

                    <!-- Category Badge -->
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium mb-3">
                        {{ $book->category->name }}
                    </span>

                    @if($isOwnProfile)
                    <!-- Action Buttons for Own Profile -->
                    <div class="flex space-x-2 pt-3 border-t">
                        <a href="/books/{{ $book->slug }}/edit" class="flex-1 px-3 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors text-sm font-medium flex items-center justify-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            <span>Edit</span>
                        </a>
                        <button onclick="deleteBook('{{ $book->slug }}', '{{ $book->title }}')" class="flex-1 px-3 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors text-sm font-medium flex items-center justify-center space-x-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus</span>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16">
                <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum ada buku</h3>
                <p class="text-gray-500 mb-6">{{ $isOwnProfile ? 'Mulai berbagi pengetahuan dengan mengupload buku pertama Anda!' : 'User ini belum mengupload buku apapun.' }}</p>
                @if($isOwnProfile)
                <a href="/upload" class="inline-flex items-center px-6 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-semibold">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Upload Buku Sekarang
                </a>
                @endif
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $books->links() }}
        </div>
        @endif
    </div>
</section>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6 transform transition-all">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                <svg class="h-10 w-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Hapus Buku?</h3>
            <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus buku "<span id="deleteBookTitle" class="font-semibold"></span>"? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex space-x-3">
                <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                    Batal
                </button>
                <button onclick="confirmDelete()" class="flex-1 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Filter Tabs
const filterTabs = document.querySelectorAll('.filter-tab');
const bookCards = document.querySelectorAll('.book-card');

filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
        filterTabs.forEach(t => {
            t.classList.remove('border-primary-500', 'text-primary-600');
            t.classList.add('border-transparent', 'text-gray-600');
        });
        tab.classList.remove('border-transparent', 'text-gray-600');
        tab.classList.add('border-primary-500', 'text-primary-600');
        
        const filter = tab.getAttribute('data-filter');
        filterBooks(filter);
    });
});

// Search Books
const searchInput = document.getElementById('searchBooks');
searchInput.addEventListener('input', (e) => {
    const searchTerm = e.target.value.toLowerCase();
    bookCards.forEach(card => {
        const title = card.getAttribute('data-title');
        if (title.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// Sort Books
const sortSelect = document.getElementById('sortBooks');
sortSelect.addEventListener('change', (e) => {
    const sortBy = e.target.value;
    sortBooks(sortBy);
});

function filterBooks(filter) {
    // This would typically filter based on backend data
    // For now, just show all
    bookCards.forEach(card => card.style.display = 'block');
}

function sortBooks(sortBy) {
    const container = document.getElementById('booksGrid');
    const cardsArray = Array.from(bookCards);
    
    cardsArray.sort((a, b) => {
        if (sortBy === 'recent') {
            return parseInt(b.getAttribute('data-date')) - parseInt(a.getAttribute('data-date'));
        } else if (sortBy === 'popular' || sortBy === 'downloads') {
            return parseInt(b.getAttribute('data-downloads')) - parseInt(a.getAttribute('data-downloads'));
        } else if (sortBy === 'title') {
            return a.getAttribute('data-title').localeCompare(b.getAttribute('data-title'));
        }
    });
    
    cardsArray.forEach(card => container.appendChild(card));
}

// Delete Book Functions
let bookToDelete = null;

function deleteBook(bookSlug, bookTitle) {
    bookToDelete = bookSlug;
    document.getElementById('deleteBookTitle').textContent = bookTitle;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    bookToDelete = null;
}

async function confirmDelete() {
    if (!bookToDelete) return;
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    try {
        const response = await fetch(`/books/${bookToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            }
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            closeDeleteModal();
            // Reload page to show updated list
            window.location.reload();
        } else {
            alert(data.message || 'Terjadi kesalahan saat menghapus buku');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan: ' + error.message);
    }
}

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', (e) => {
    if (e.target.id === 'deleteModal') {
        closeDeleteModal();
    }
});
</script>
@endpush