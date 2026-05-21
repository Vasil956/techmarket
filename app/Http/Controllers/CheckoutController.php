<?php
namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = $this->cartWithProducts();
        if (empty($cart['items'])) return redirect()->route('cart.index')->with('success', 'Добавете продукти преди плащане.');
        return view('checkout.create', ['cart' => $cart]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required','string','max:120'], 'email' => ['required','email','max:160'], 'phone' => ['required','string','max:40'],
            'city' => ['required','string','max:80'], 'address' => ['required','string','max:255'], 'notes' => ['nullable','string','max:1000'],
        ]);
        $cart = $this->cartWithProducts();
        if (empty($cart['items'])) return redirect()->route('cart.index');

        $order = DB::transaction(function () use ($data, $cart) {
            $order = Order::create($data + ['order_number' => 'TM-'.now()->format('Ymd').'-'.random_int(1000,9999), 'payment_method' => 'cash_on_delivery', 'payment_status' => 'pending', 'subtotal' => $cart['subtotal'], 'shipping' => $cart['shipping'], 'total' => $cart['total']]);
            foreach ($cart['items'] as $item) {
                $order->items()->create(['product_id' => $item['product']->id, 'product_name' => $item['product']->name, 'quantity' => $item['qty'], 'unit_price' => $item['product']->price, 'line_total' => $item['line']]);
                $item['product']->decrement('stock', $item['qty']);
            }
            return $order;
        });
        session()->forget('cart');
        return redirect()->route('orders.show', $order)->with('success', 'Поръчката е направена успешно.');
    }

    public function show(Order $order) { return view('orders.show', ['order' => $order->load('items')]); }

    private function cartWithProducts(): array
    {
        $cart = session('cart', []); $items = []; $subtotal = 0;
        foreach (Product::whereIn('id', array_keys($cart))->get() as $product) { $qty = min($cart[$product->id], $product->stock); $line = $product->price * $qty; $subtotal += $line; $items[] = compact('product','qty','line'); }
        $shipping = $subtotal > 0 && $subtotal < 500 ? 9.99 : 0;
        return ['items'=>$items,'subtotal'=>$subtotal,'shipping'=>$shipping,'total'=>$subtotal + $shipping];
    }
}
