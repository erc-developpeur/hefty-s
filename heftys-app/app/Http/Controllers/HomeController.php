<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'featured' => Product::available()->where('is_featured', true)->with('category')->take(3)->get(),
            'newProducts' => Product::available()->where('is_new', true)->latest()->take(4)->get(),
            'reviews' => config('heftys.reviews'),
        ]);
    }
}
