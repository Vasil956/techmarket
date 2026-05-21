<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($request->filled('q')) $query->where(fn($q) => $q->where('name','like','%'.$request->q.'%')->orWhere('brand','like','%'.$request->q.'%'));
        if ($request->filled('category')) $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        return view('store.products', ['products' => $query->latest()->paginate(9)->withQueryString(), 'categories' => Category::all()]);
    }

    public function show(Product $product) { return view('store.product', ['product' => $product->load('category')]); }
}
