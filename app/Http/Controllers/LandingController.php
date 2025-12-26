<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use App\Models\User;

class LandingController extends Controller
{
    public function index()
    {
        // Statistik
        $stats = [
            'books' => Book::where('status', 'approved')->count(),
            'users' => User::count(),
            'downloads' => Book::sum('download_count'),
            'new_books' => Book::whereMonth('created_at', now()->month)->count(),
        ];

        // Buku populer
        $popularBooks = Book::with('category')
            ->where('status', 'approved')
            ->orderByDesc('download_count')
            ->limit(6)
            ->get();

        // Kategori populer
        $categories = Category::where('is_active', true)
            ->orderByDesc('books_count')
            ->limit(6)
            ->get();

        return view('landing', compact('stats', 'popularBooks', 'categories'));
    }
}
