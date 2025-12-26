@extends('app')
@section('content')
<div class="bg-white border-b">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center space-x-2 text-sm text-gray-600">
            <a href="/" class="hover:text-primary-600">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-800 font-medium">Upload Buku</span>
        </div>
    </div>
</div>

@if(session('error'))
<div class="container mx-auto px-4 max-w-4xl mt-4">
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4">
        <div class="flex">
            <svg class="w-5 h-5 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
            <p class="text-sm text-red-800 font-medium">{{ session('error') }}</p>
        </div>
    </div>
</div>
@endif

<section class="py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="bg-white rounded-lg shadow-md p-8 mb-6">
            <div class="flex items-center space-x-3 mb-6">
                <div class="bg-primary-100 p-3 rounded-full">
                    <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Upload Buku Baru</h1>
                    <p class="text-gray-600">Bagikan pengetahuan dengan komunitas</p>
                </div>
            </div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                <div class="flex">
                    <svg class="w-5 h-5 text-blue-500 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="text-sm text-blue-800 font-medium">Pastikan buku yang Anda upload:</p>
                        <ul class="text-sm text-blue-700 mt-2 space-y-1">
                            <li>• Tidak melanggar hak cipta</li>
                            <li>• Format PDF dengan ukuran maksimal 50MB</li>
                            <li>• Memiliki kualitas yang baik dan dapat dibaca</li>
                        </ul>
                    </div>
                </div>
            </div>

            <form id="uploadForm" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        File Buku <span class="text-red-500">*</span>
                    </label>
                    <div id="dropzone" class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-primary-500 transition-colors cursor-pointer bg-gray-50">
                        <input type="file" id="bookFile" accept=".pdf" class="hidden">
                        <div id="dropzoneContent">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            <p class="text-gray-600 font-medium mb-2">Seret & lepas file PDF di sini</p>
                            <p class="text-gray-500 text-sm mb-4">atau</p>
                            <button type="button" class="px-6 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors">
                                Pilih File
                            </button>
                            <p class="text-xs text-gray-500 mt-3">Maksimal ukuran file: 50MB</p>
                        </div>
                        <div id="filePreview" class="hidden">
                            <div class="flex items-center justify-center space-x-3">
                                <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd" />
                                </svg>
                                <div class="text-left">
                                    <p id="fileName" class="font-medium text-gray-800"></p>
                                    <p id="fileSize" class="text-sm text-gray-500"></p>
                                </div>
                                <button type="button" id="removeFile" class="text-red-500 hover:text-red-700">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cover Image (TAMBAHKAN INI) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Cover Buku (Opsional)
                    </label>
                    <div id="coverDropzone" class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-primary-500 transition-colors cursor-pointer bg-gray-50">
                        <input type="file" id="coverImage" name="coverImage" accept="image/*" class="hidden">
                        <div id="coverDropzoneContent">
                            <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-gray-600 text-sm mb-2">Klik atau seret gambar cover di sini</p>
                            <button type="button" class="px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors text-sm">
                                Pilih Gambar
                            </button>
                            <p class="text-xs text-gray-500 mt-2">JPG, PNG atau GIF (Max. 2MB)</p>
                        </div>
                        <div id="coverPreview" class="hidden">
                            <img id="coverPreviewImage" src="" alt="Cover preview" class="max-h-48 mx-auto rounded-lg mb-3">
                            <p id="coverFileName" class="text-sm text-gray-600 mb-2"></p>
                            <button type="button" id="removeCover" class="text-red-500 hover:text-red-700 text-sm font-medium">
                                Hapus Cover
                            </button>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Jika tidak diupload, cover akan di-generate otomatis</p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Judul Buku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="title" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Masukkan judul buku">
                    </div>

                    <div>
                        <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">
                            Penulis <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="author" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama penulis">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select id="category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Pilih kategori</option>
                                @foreach($categories ?? [] as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="language" class="block text-sm font-semibold text-gray-700 mb-2">
                            Bahasa <span class="text-red-500">*</span>
                        </label>
                        <select id="language" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="">Pilih bahasa</option>
                            <option value="id">Indonesia</option>
                            <option value="en">English</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="pages" class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Halaman
                        </label>
                        <input type="number" id="pages" min="1" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: 350">
                    </div>

                    <div>
                        <label for="publishYear" class="block text-sm font-semibold text-gray-700 mb-2">
                            Tahun Terbit
                        </label>
                        <input type="number" id="publishYear" min="1900" max="2024" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: 2024">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                        Deskripsi Buku <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" required rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" placeholder="Jelaskan tentang buku ini, apa yang akan dipelajari pembaca, dan untuk siapa buku ini cocok..."></textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-xs text-gray-500">Minimal 100 karakter</p>
                        <p id="charCount" class="text-xs text-gray-500">0 / 100</p>
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                    <div class="flex items-start">
                        <input type="checkbox" id="agreement" required class="mt-1 mr-3">
                        <label for="agreement" class="text-sm text-gray-700">
                            Saya menyatakan bahwa buku yang saya upload <span class="font-semibold">tidak melanggar hak cipta</span> dan saya memiliki izin untuk membagikannya. Saya bertanggung jawab penuh atas konten yang saya upload.
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-4 border-t">
                    <a href="/" class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-semibold flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span>Upload Buku</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-primary-50 rounded-lg p-6 border border-primary-200">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
                <svg class="w-5 h-5 text-primary-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
                Tips Upload Buku
            </h3>
            <ul class="text-sm text-gray-700 space-y-2">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-primary-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>Gunakan judul yang jelas dan deskriptif</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-primary-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>Tulis deskripsi yang lengkap dan menarik</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-primary-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>Pilih kategori yang sesuai agar mudah ditemukan</span>
                </li>
            </ul>
        </div>
    </div>
</section>

<div id="successModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg max-w-md w-full p-6 transform transition-all">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Buku Berhasil Diupload!</h3>
            <p class="text-gray-600 mb-6">Terima kasih telah berkontribusi. Buku Anda sedang dalam proses review dan akan segera tersedia untuk komunitas.</p>
            <div class="flex space-x-3">
                <button onclick="window.location.href='/'" class="flex-1 px-4 py-2 border-2 border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                    Ke Beranda
                </button>
                <button onclick="window.location.reload()" class="flex-1 px-4 py-2 bg-primary-500 text-white rounded-lg hover:bg-primary-600 transition-colors font-medium">
                    Upload Lagi
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dropzone = document.getElementById('dropzone');
    const bookFile = document.getElementById('bookFile');
    const dropzoneContent = document.getElementById('dropzoneContent');
    const filePreview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeFile = document.getElementById('removeFile');
    const description = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const uploadForm = document.getElementById('uploadForm');
    const successModal = document.getElementById('successModal');

    // Cover Image Elements
    const coverDropzone = document.getElementById('coverDropzone');
    const coverImage = document.getElementById('coverImage');
    const coverDropzoneContent = document.getElementById('coverDropzoneContent');
    const coverPreview = document.getElementById('coverPreview');
    const coverPreviewImage = document.getElementById('coverPreviewImage');
    const coverFileName = document.getElementById('coverFileName');
    const removeCover = document.getElementById('removeCover');

    // Book File Dropzone Handlers
    dropzone.addEventListener('click', (e) => {
        if (!e.target.closest('#removeFile')) {
            bookFile.click();
        }
    });

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-primary-500', 'bg-primary-50');
    });

    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-primary-500', 'bg-primary-50');
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-primary-500', 'bg-primary-50');
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });

    bookFile.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFile(e.target.files[0]);
        }
    });

    function handleFile(file) {
        if (file.type !== 'application/pdf') {
            alert('Hanya file PDF yang diperbolehkan!');
            return;
        }

        const maxSize = 50 * 1024 * 1024;
        if (file.size > maxSize) {
            alert('Ukuran file maksimal 50MB!');
            return;
        }

        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        dropzoneContent.classList.add('hidden');
        filePreview.classList.remove('hidden');
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    removeFile.addEventListener('click', (e) => {
        e.stopPropagation();
        bookFile.value = '';
        dropzoneContent.classList.remove('hidden');
        filePreview.classList.add('hidden');
    });

    // Cover Image Handlers
    coverDropzone.addEventListener('click', (e) => {
        if (!e.target.closest('#removeCover')) {
            coverImage.click();
        }
    });

    coverDropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        coverDropzone.classList.add('border-primary-500', 'bg-primary-50');
    });

    coverDropzone.addEventListener('dragleave', () => {
        coverDropzone.classList.remove('border-primary-500', 'bg-primary-50');
    });

    coverDropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        coverDropzone.classList.remove('border-primary-500', 'bg-primary-50');
        const files = e.dataTransfer.files;
        if (files.length > 0 && files[0].type.startsWith('image/')) {
            handleCoverFile(files[0]);
        }
    });

    coverImage.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleCoverFile(e.target.files[0]);
        }
    });

    function handleCoverFile(file) {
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
            coverPreviewImage.src = e.target.result;
            coverFileName.textContent = file.name;
            coverDropzoneContent.classList.add('hidden');
            coverPreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    removeCover.addEventListener('click', (e) => {
        e.stopPropagation();
        coverImage.value = '';
        coverDropzoneContent.classList.remove('hidden');
        coverPreview.classList.add('hidden');
    });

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

    // Form Submit Handler - HANYA SATU!
    let isSubmitting = false; // Flag untuk mencegah double submit

    uploadForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Cegah double submit
        if (isSubmitting) {
            console.log('Form sedang diproses, mohon tunggu...');
            return;
        }

        if (!bookFile.files.length) {
            alert('Silakan pilih file buku terlebih dahulu!');
            return;
        }

        if (description.value.length < 100) {
            alert('Deskripsi minimal 100 karakter!');
            return;
        }

        // Set flag dan disable button
        isSubmitting = true;
        const submitButton = uploadForm.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2 inline" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mengupload...';

        const formData = new FormData();
        formData.append('bookFile', bookFile.files[0]);

        // Tambahkan cover image jika ada
        if (coverImage.files.length > 0) {
            formData.append('coverImage', coverImage.files[0]);
        }

        formData.append('title', document.getElementById('title').value);
        formData.append('author', document.getElementById('author').value);
        formData.append('category', document.getElementById('category').value);
        formData.append('language', document.getElementById('language').value);
        formData.append('pages', document.getElementById('pages').value || '');
        formData.append('publishYear', document.getElementById('publishYear').value || '');
        formData.append('description', description.value);
        formData.append('agreement', document.getElementById('agreement').checked ? '1' : '0');

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value;

        console.log('Mengirim data upload...');

        try {
            const response = await fetch('/upload', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: formData
            });

            const data = await response.json();
            console.log('Response:', data);

            if (response.ok && data.success) {
                successModal.classList.remove('hidden');
            } else {
                if (data.errors) {
                    let errorMessage = 'Validasi gagal:\n\n';
                    Object.keys(data.errors).forEach(key => {
                        errorMessage += `${key}: ${data.errors[key].join(', ')}\n`;
                    });
                    alert(errorMessage);
                } else {
                    alert(data.message || 'Terjadi kesalahan saat mengupload buku');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan: ' + error.message);
        } finally {
            // Reset flag dan button
            isSubmitting = false;
            submitButton.disabled = false;
            submitButton.innerHTML = originalButtonText;
        }
    });
</script>
@endpush