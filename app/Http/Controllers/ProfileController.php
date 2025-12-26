<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // ProfileController.php
    public function show($username)
    {
        $user = User::where('username', $username)->firstOrFail();
        $isOwnProfile = auth()->check() && auth()->id() === $user->id;

        $books = Book::where('uploader_id', $user->id)
            ->with(['category'])
            ->latest()
            ->paginate(12);

        $totalBooks = $user->books()->count();
        $totalViews = $user->books()->sum('view_count');
        $totalDownloads = $user->books()->sum('download_count');
        $averageRating = $user->books()->avg('rating');

        return view('profile', compact(
            'user',
            'books',
            'isOwnProfile',
            'totalBooks',
            'totalViews',
            'totalDownloads',
            'averageRating'
        ));
    }

    // BookController.php - Delete method
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        // Check authorization
        if (auth()->id() !== $book->uploader_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Delete files
        Storage::delete($book->file_path);
        if ($book->cover_image_path) {
            Storage::delete($book->cover_image_path);
        }

        $book->delete();

        return response()->json(['success' => true, 'message' => 'Buku berhasil dihapus']);
    }
}
