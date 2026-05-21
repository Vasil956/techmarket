<div class="card">
    <a href="{{ route('products.show', $product) }}"><div class="product-img">{{ $product->image ?? '⚡' }}</div></a>
    <p class="muted">{{ $product->brand }} · {{ $product->category->name }}</p>
    <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
    <p class="muted">{{ $product->short_description }}</p>
    <div class="row"><div><span class="price">{{ number_format($product->price,2) }} лв.</span>@if($product->old_price)<span class="old">{{ number_format($product->old_price,2) }}</span>@endif</div></div>
    <form method="post" action="{{ route('cart.store', $product) }}">@csrf<button class="btn" style="width:100%;margin-top:14px">Добави в количката</button></form>
</div>
