<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index() { return view('cart.index', ['cart' => $this->cartWithProducts()]); }

    public function store(Request $request, Product $product)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $quantity, $product->stock);
        session(['cart' => $cart]);
        return back()->with('success', 'Продуктът е добавен в количката.');
    }

    public function update(Request $request, Product $product)
    {
        $cart = session('cart', []);
        $qty = max(0, (int) $request->input('quantity', 1));
        if ($qty === 0) unset($cart[$product->id]); else $cart[$product->id] = min($qty, $product->stock);
        session(['cart' => $cart]);
        return back()->with('success', 'Количката е обновена.');
    }

    public function destroy(Product $product)
    {
        $cart = session('cart', []); unset($cart[$product->id]); session(['cart' => $cart]);
        return back()->with('success', 'Продуктът е премахнат.');
    }

    private function cartWithProducts(): array
    {
        $cart = session('cart', []); $items = []; $subtotal = 0;
        if ($cart) {
            foreach (Product::whereIn('id', array_keys($cart))->get() as $product) {
                $qty = $cart[$product->id]; $line = $product->price * $qty; $subtotal += $line;
                $items[] = compact('product','qty','line');
            }
        }
        return ['items' => $items, 'subtotal' => $subtotal, 'shipping' => $subtotal > 0 && $subtotal < 500 ? 9.99 : 0, 'total' => $subtotal + ($subtotal > 0 && $subtotal < 500 ? 9.99 : 0)];
    }
}
