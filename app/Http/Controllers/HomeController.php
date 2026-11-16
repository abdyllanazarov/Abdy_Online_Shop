<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class HomeController extends Controller
{
    /**
     * Display product catalog with search, filters and category pills.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();

        $query = Product::with('category');

        // Filter by Category
        if ($request->filled('category')) {
            $categorySlug = $request->query('category');
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        // Search by keyword
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter featured only
        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        // Sorting
        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $featuredProducts = Product::where('is_featured', true)->take(4)->get();

        return view('home', compact('categories', 'products', 'featuredProducts', 'sort'));
    }

    /**
     * Switch language between Turkmen (tk), Russian (ru), English (en).
     */
    public function changeLanguage(Request $request, string $locale)
    {
        $supported = ['tk', 'ru', 'en'];

        if (in_array($locale, $supported, true)) {
            session(['locale' => $locale]);
            Cookie::queue('locale', $locale, 60 * 24 * 365);
        }

        $referer = $request->headers->get('referer');
        if ($referer && !str_contains($referer, '/language/')) {
            return redirect()->to($referer);
        }

        return redirect()->route('home');
    }
}

