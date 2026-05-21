<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        return view('store.home', [
            'featuredProducts' => Product::with('category')->where('is_featured', true)->latest()->get(),
            'latestProducts' => Product::with('category')->latest()->take(8)->get(),
            'categories' => Category::withCount('products')->get(),
        ]);
    }
}
