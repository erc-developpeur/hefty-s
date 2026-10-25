<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $categorySlug = $request->string('categorie')->toString();

        $products = Product::query()
            ->with('category')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->when($categorySlug, fn ($query) => $query->whereRelation('category', 'slug', $categorySlug))
            ->orderByDesc('is_available')
            ->orderBy('name')
            ->get();

        // On regroupe par catégorie pour afficher une section par catégorie
        $categories = Category::orderBy('position')->get();
        $grouped = $categories
            ->map(fn (Category $category) => [
                'category' => $category,
                'products' => $products->where('category_id', $category->id),
            ])
            ->filter(fn ($group) => $group['products']->isNotEmpty());

        return view('menu.index', [
            'categories' => $categories,
            'grouped' => $grouped,
            'search' => $search,
            'currentCategory' => $categorySlug,
        ]);
    }

    public function show(Product $product): View
    {
        $suggestions = Product::available()
            ->where('category_id', '!=', $product->category_id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('menu.show', compact('product', 'suggestions'));
    }
}
