<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class BookController extends Controller
{

    /**
     * Display all books with filters
     */
    public function index(Request $request)
    {
        $query = Book::with(['category', 'uploader'])
            ->where('status', 'approved');

        // Filter by category
        if ($request->has('category') && !empty($request->category)) {
            $categories = is_array($request->category) ? $request->category : [$request->category];
            $query->whereIn('category_id', $categories);
        }

        // Filter by format
        if ($request->has('format') && !empty($request->format)) {
            $formats = is_array($request->format) ? $request->format : [$request->format];
            $query->whereIn('file_type', $formats);
        }

        // Filter by language
        if ($request->has('language') && !empty($request->language)) {
            $languages = is_array($request->language) ? $request->language : [$request->language];
            $query->whereIn('language', $languages);
        }

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'most_downloaded':
                $query->orderBy('download_count', 'desc');
                break;
            case 'most_viewed':
                $query->orderBy('view_count', 'desc');
                break;
            case 'highest_rated':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->latest();
        }

        // Pagination
        $books = $query->paginate(20);

        // Get categories with book count
        $categories = Category::active()
            ->withCount(['books' => function ($q) {
                $q->where('status', 'approved');
            }])
            ->ordered()
            ->get();

        // If AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'books' => $books->items(),
                'pagination' => [
                    'current_page' => $books->currentPage(),
                    'last_page' => $books->lastPage(),
                    'per_page' => $books->perPage(),
                    'total' => $books->total(),
                ]
            ]);
        }

        return view('books', compact('books', 'categories'));
    }

    /**
     * Display the upload form
     */
    public function create()
    {
        $categories = Category::active()->ordered()->get();
        return view('upload', compact('categories'));
    }

    /**
     * Store a newly uploaded book
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'author' => 'required|string|max:255',
                'category' => 'required|exists:categories,id',
                'language' => 'required|in:id,en,other',
                'pages' => 'nullable|integer|min:1',
                'publishYear' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
                'tags' => 'nullable|string',
                'description' => 'required|string|min:100',
                'bookFile' => 'required|file|mimes:pdf|max:51200',
                'coverImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Tambahkan validasi cover
                'agreement' => 'required'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::info("Error: {$e}");
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        }

        try {
            // Handle file upload
            $file = $request->file('bookFile');
            $originalFileName = $file->getClientOriginalName();
            $fileSize = round($file->getSize() / 1024);

            $fileName = time() . '_' . Str::slug(pathinfo($originalFileName, PATHINFO_FILENAME)) . '.pdf';
            $filePath = $file->storeAs('books', $fileName, 'public');

            // Handle cover image upload
            $coverImagePath = null;
            if ($request->hasFile('coverImage')) {
                $coverFile = $request->file('coverImage');
                $coverFileName = time() . '_cover_' . Str::slug($validated['title']) . '.' . $coverFile->getClientOriginalExtension();
                $coverImagePath = $coverFile->storeAs('covers', $coverFileName, 'public');
            }

            // Generate slug
            $slug = Str::slug($validated['title']);
            $slugCount = Book::where('slug', 'LIKE', $slug . '%')->count();
            if ($slugCount > 0) {
                $slug = $slug . '-' . ($slugCount + 1);
            }

            // Create book record
            $book = Book::create([
                'title' => $validated['title'],
                'slug' => $slug,
                'author' => $validated['author'],
                'description' => $validated['description'],
                'category_id' => $validated['category'],
                'uploader_id' => Auth::id(),
                'file_path' => $filePath,
                'file_name' => $originalFileName,
                'file_type' => 'PDF',
                'file_size' => $fileSize,
                'cover_image_path' => $coverImagePath, // Simpan path cover
                'language' => $validated['language'],
                'pages' => $validated['pages'] ?? null,
                'publish_year' => $validated['publishYear'] ?? null,
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
            ]);

            Auth::user()->increment('free_downloads_remaining');

            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil diupload! Anda mendapatkan +1 kredit download.',
                'book_id' => $book->id,
                'credits' => Auth::user()->free_downloads_remaining
            ], 200);
        } catch (\Exception $e) {
            // Rollback files jika ada error
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            if (isset($coverImagePath) && Storage::disk('public')->exists($coverImagePath)) {
                Storage::disk('public')->delete($coverImagePath);
            }

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display book detail
     */
    public function show($slug)
    {
        $book = Book::where('slug', $slug)
            ->where('status', 'approved')
            ->with(['category', 'uploader'])
            ->firstOrFail();

        // Increment view count
        $book->increment('view_count');

        // Get related books (same category, exclude current book)
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('status', 'approved')
            ->inRandomOrder()
            ->limit(4)
            ->get();

        // Format language
        $languages = [
            'id' => 'Indonesia',
            'en' => 'English',
            'other' => 'Lainnya'
        ];
        $book->language_name = $languages[$book->language] ?? 'Tidak diketahui';

        return view('detail', compact('book', 'relatedBooks'));
    }


    /**
     * Download book file
     */
    public function download($slug)
    {
        // Find by slug instead of id
        $book = Book::where('slug', $slug)->firstOrFail();

        if (!Storage::disk('public')->exists($book->file_path)) {
            abort(404, 'File tidak ditemukan');
        }

        $user = Auth::user();

        // Validasi kredit
        if ($user->id !== $book->uploader_id) {
            if ($user->free_downloads_remaining <= 0) {
                return redirect()->route('books.create')
                    ->with('error', 'Kredit download Anda habis!');
            }
            $user->decrement('free_downloads_remaining');
        }

        $book->increment('download_count');

        // Baca file content langsung
        $fileContent = Storage::disk('public')->get($book->file_path);
        $mimeType = Storage::disk('public')->mimeType($book->file_path);

        \Log::info("Downloaded: {$book->file_name}, Size: " . strlen($fileContent) . " bytes");

        // PAKAI INLINE untuk Ngrok compatibility
        return response($fileContent)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . $book->file_name . '"')
            ->header('Content-Length', strlen($fileContent))
            ->header('Cache-Control', 'public, must-revalidate, max-age=0')
            ->header('Pragma', 'public');
    }

    /**
     * Display user's uploaded books
     */
    public function myBooks()
    {
        $books = Book::where('uploader_id', Auth::id())
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('books.my-books', compact('books'));
    }

    // BookController.php

    public function edit($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();

        // Check authorization
        if (auth()->id() !== $book->uploader_id) {
            abort(403, 'Unauthorized');
        }

        $categories = Category::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('edit', compact('book', 'categories'));
    }

    public function update(Request $request, $slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();

        // Check authorization
        if (auth()->id() !== $book->uploader_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|exists:categories,id',
            'language' => 'required|in:id,en,other',
            'pages' => 'nullable|integer|min:1',
            'publishYear' => 'nullable|integer|min:1900|max:' . date('Y'),
            'description' => 'required|string|min:100',
            'coverImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update cover if new image uploaded
        if ($request->hasFile('coverImage')) {
            // Delete old cover
            if ($book->cover_image_path) {
                Storage::delete($book->cover_image_path);
            }

            $coverPath = $request->file('coverImage')->store('covers', 'public');
            $book->cover_image_path = $coverPath;
        }

        // Update book data
        $book->title = $validated['title'];
        $book->author = $validated['author'];
        $book->category_id = $validated['category'];
        $book->language = $validated['language'];
        $book->pages = $validated['pages'];
        $book->publish_year = $validated['publishYear'];
        $book->description = $validated['description'];

        // Update slug if title changed
        $newSlug = Str::slug($validated['title']);

        // Make sure slug is unique (skip current book)
        $count = 1;
        $originalSlug = $newSlug;
        while (Book::where('slug', $newSlug)->where('id', '!=', $book->id)->exists()) {
            $newSlug = $originalSlug . '-' . $count;
            $count++;
        }

        $book->slug = $newSlug;
        $book->save();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil diperbarui',
            'book' => $book,
            'redirect' => route('books.show', $book->slug) // Return new slug for redirect
        ]);
    }

    public function destroy($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();

        // Check authorization
        if (auth()->id() !== $book->uploader_id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Delete files
        Storage::delete($book->file_path);
        if ($book->cover_image_path) {
            Storage::delete($book->cover_image_path);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dihapus'
        ]);
    }
}
