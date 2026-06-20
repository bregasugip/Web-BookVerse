<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $newReleases = Book::with('seller', 'category')
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $bestsellers = Book::with('seller', 'category')
            ->where('is_active', true)
            ->where('is_bestseller', true)
            ->take(8)
            ->get();

        $categories = Category::where('is_active', true)->get();

        return view('welcome', compact('newReleases', 'bestsellers', 'categories'));
    }

    public function katalog(Request $request)
    {
        $query = Book::with('seller', 'category')->where('is_active', true);

        // Group search queries inside a subquery to avoid messing up active or category conditions
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Min/Max Price filter
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Preset Price Range filter
        if ($request->filled('price_range') && $request->price_range !== 'all') {
            switch ($request->price_range) {
                case 'under_50':
                    $query->where('price', '<', 50000);
                    break;
                case '50_100':
                    $query->whereBetween('price', [50000, 100000]);
                    break;
                case '100_200':
                    $query->whereBetween('price', [100000, 200000]);
                    break;
                case 'over_200':
                    $query->where('price', '>', 200000);
                    break;
            }
        }

        // Sorting
        $sort = $request->input('sort', 'relevansi');
        switch ($sort) {
            case 'terbaru':
                $query->latest();
                break;
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'terlaris':
                $query->orderBy('is_bestseller', 'desc');
                break;
            case 'relevansi':
            default:
                $query->latest();
                break;
        }

        $books = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();

        return view('katalog.index', compact('books', 'categories'));
    }

    public function show($slug)
    {
        $book = Book::with('seller', 'category', 'reviews.user')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('katalog.show', compact('book', 'relatedBooks'));
    }
}
