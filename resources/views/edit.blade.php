@extends('app')
@section('content')
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center space-x-2 text-sm text-gray-600">
            <a href="/" class="hover:text-primary-600">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="/profile/{{ auth()->user()->username }}" class="hover:text-primary-600">My Profile</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-800 font-medium">Edit Buku</span>
        </div>
    </div>
</div>

<section class="py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="flex items-center space-x-3 mb-6">
                <div class="bg-blue-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Edit Buku</h1>
                    <p class="text-gray-600">Perbarui informasi buku Anda</p>
                </div>
            </div>

            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 text-yellow-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="text-sm text-yellow-800 font-medium">Catatan:</p>
                        <ul class="text-sm text-yellow-700 mt-2 space-y-1">
                            <li>• File PDF tidak dapat diubah. Jika ingin mengubah file, hapus dan upload ulang buku ini.</li>
                            <li>• Cover buku dapat diubah dengan mengupload gambar baru.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <form id="editForm" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Current Cover -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cover Saat Ini
                    </label>
                    <div class="flex items-start space-x-4">
                        @if($book->cover_image_path)
                        <img src="{{ asset('storage/' . $book->cover_image_path) }}"
                            alt="Current cover"
                            class="w-32 h-40 object-cover rounded-lg shadow">
                        @else
                        <div class="w-32 h-40 bg-gradient-to-br {{ getCategoryGradient($book->category->name) }} rounded-lg flex items-center justify-center text-white">
                            <svg class="w-12 h-12 opacity-80" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                        </div>
                        @endif
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-2">{{ $book->cover_image_path ? 'Ganti dengan cover baru:' : 'Belum ada cover, upload sekarang:' }}</p>
                            <input type="file" id="newCoverImage" name="coverImage" accept="image/*" class="text-sm">
                            <p class="text-xs text-gray-500 mt-1">JPG, PNG atau GIF (Max. 2MB)</p>
                        </div>
                    </div>
                </div>

                <!-- Cover Preview (New) -->
                <div id="newCoverPreview" class="hidden">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Preview Cover Baru
                    </label>
                    <div class="flex items-start space-x-4">
                        <img id="newCoverPreviewImage" src="" alt="New cover preview" class="w-32 h-40 object-cover rounded-lg shadow">
                        <button type="button" id="removeNewCover" class="text-red-500 hover:text-red-700 text-sm font-medium">
                            Batalkan Perubahan Cover
                        </button>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" required value="{{ $book->title }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Masukkan judul buku">
                    </div>

                    <div>
                        <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">
                            Penulis <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="author" name="author" required value="{{ $book->author }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama penulis">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="category" name="category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Pilih kategori</option>
                            @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="language" class="block text-sm font-semibold text-gray-700 mb-2">
                            Bahasa <span class="text-red-500">*</span>
                        </label>
                        <select id="language" name="language" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Pilih bahasa</option>
                            <option value="id" {{ $book->language == 'id' ? 'selected' : '' }}>Indonesia</option>
                            <option value="en" {{ $book->language == 'en' ? 'selected' : '' }}>English</option>
                            <option value="other" {{ $book->language == 'other' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="pages" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Halaman
                        </label>
                        <input type="number" id="pages" name="pages" min="1" value="{{ $book->pages }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: 350">
                    </div>

                    <div>
                        <label for="publishYear" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tahun Terbit
                        </label>
                        <input type="number" id="publishYear" name="publishYear" min="1900" max="2024" value="{{ $book->publish_year }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: 2024">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi Buku <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" required rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" placeholder="Jelaskan tentang buku ini, apa yang akan dipelajari pembaca, dan untuk siapa buku ini cocok...">{{ $book->description }}</textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-xs text-gray-500">Minimal 100 karakter</p>
                        <p id="charCount" class="text-xs text-gray-500">{{ strlen($book->description) }} / 100</p>
                    </div>
                </div>

                <!-- File Info (Read-only) -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Informasi File</h3>
                    <div class="grid md:grid-cols-3 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600">Nama File:</span>
                            <p class="font-medium text-gray-800">{{ $book->file_name }}</p>
                        </div>
                        <div>
                            <span class="text-gray-600">Ukuran:</span>
                            <p class="font-medium text-gray-800">{{ number_format($book->file_size / 1024, 2) }} MB</p>
                        </div>
                        <div>
                            <span class="text-gray-600">Format:</span>
                            <p class="font-medium text-gray-800">{{ $book->file_type }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t">
                    <a href="/profile/{{ auth()->user()->username }}" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-semibold flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Success Modal -->
<div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6 transform transition-all">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Berhasil Diperbarui!</h3>
            <p class="text-gray-600 mb-6">Perubahan pada buku Anda telah disimpan.</p>
            <div class="flex space-x-3">
                <a href="/profile/{{ auth()->user()->username }}" class="flex-1 px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-medium">
                    Ke Profile
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const editForm = document.getElementById('editForm');
    const successModal = document.getElementById('successModal');
    const newCoverImage = document.getElementById('newCoverImage');
    const newCoverPreview = document.getElementById('newCoverPreview');
    const newCoverPreviewImage = document.getElementById('newCoverPreviewImage');
    const removeNewCover = document.getElementById('removeNewCover');

    // Description Character Counter
    description.addEventListener('input', () => {
        const count = description.value.length;
        charCount.textContent = `${count} / 100`;

        if (count >= 100) {
            charCount.classList.remove('text-gray-500');
            charCount.classList.add('text-green-600');
        } else {
            charCount.classList.remove('text-green-600');
            charCount.classList.add('text-gray-500');
        }
    });

    // New Cover Preview
    newCoverImage.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            const file = e.target.files[0];

            if (!file.type.startsWith('image/')) {
                alert('Hanya file gambar yang diperbolehkan!');
                return;
            }

            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                alert('Ukuran gambar maksimal 2MB!');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                newCoverPreviewImage.src = e.target.result;
                newCoverPreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    removeNewCover.addEventListener('click', () => {
        newCoverImage.value = '';
        newCoverPreview.classList.add('hidden');
    });

    // Form Submit Handler
    let isSubmitting = false;

    editForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        if (isSubmitting) {
            return;
        }

        if (description.value.length < 100) {
            alert('Deskripsi minimal 100 karakter!');
            return;
        }

        isSubmitting = true;
        const submitButton = editForm.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2 inline" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menyimpan...';

        const formData = new FormData();

        // Add cover image if changed
        if (newCoverImage.files.length > 0) {
            formData.append('coverImage', newCoverImage.files[0]);
        }

        formData.append('title', document.getElementById('title').value);
        formData.append('author', document.getElementById('author').value);
        formData.append('category', document.getElementById('category').value);
        formData.append('language', document.getElementById('language').value);
        formData.append('pages', document.getElementById('pages').value || '');
        formData.append('publishYear', document.getElementById('publishYear').value || '');
        formData.append('description', description.value);
        formData.append('_method', 'PUT');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        try {
            const response = await fetch('/books/{{ $book->slug }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            });

            // Debug: log status dan response
            console.log('Response status:', response.status);

            let data;
            const contentType = response.headers.get('content-type');

            if (contentType && contentType.includes('application/json')) {
                data = await response.json();
            } else {
                // Jika bukan JSON, ambil sebagai text untuk debug
                const text = await response.text();
                console.error('Non-JSON response:', text);
                alert('Server error: ' + text.substring(0, 200));
                return;
            }

            if (response.ok && data.success) {
                // Update link di modal jika slug berubah
                if (data.redirect) {
                    const viewBookLink = document.querySelector('a[href*="books.show"]');
                    if (viewBookLink) {
                        viewBookLink.href = data.redirect;
                    }
                }
                successModal.classList.remove('hidden');
            } else {
                if (data.errors) {
                    let errorMessage = 'Validasi gagal:\n\n';
                    Object.keys(data.errors).forEach(key => {
                        errorMessage += `${key}: ${data.errors[key].join(', ')}\n`;
                    });
                    alert(errorMessage);
                } else {
                    alert(data.message || 'Terjadi kesalahan saat memperbarui buku');
                }
            }
        } catch (error) {
            console.error('Fetch error:', error);
            alert('Terjadi kesalahan: ' + error.message);
        } finally {
            isSubmitting = false;
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    });
</script>
@endpush