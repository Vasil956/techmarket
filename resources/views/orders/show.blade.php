@extends('layouts.app')
@section('title','Поръчка '.$order->order_number)
@section('content')
<section class="section"><div class="container"><div class="card"><h1>Поръчката е приета ✅</h1><p class="muted">Номер: {{ $order->order_number }}</p><p>Статус на плащане: <strong>{{ $order->payment_status }}</strong></p><p>Клиент: {{ $order->customer_name }} · {{ $order->email }} · {{ $order->phone }}</p><p>Адрес: {{ $order->city }}, {{ $order->address }}</p><table class="table"><thead><tr><th>Продукт</th><th>Количество</th><th>Цена</th><th>Общо</th></tr></thead><tbody>@foreach($order->items as $item)<tr><td>{{ $item->product_name }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->unit_price,2) }} лв.</td><td>{{ number_format($item->line_total,2) }} лв.</td></tr>@endforeach</tbody></table><h2>Общо платено: {{ number_format($order->total,2) }} лв.</h2><a class="btn" href="{{ route('products.index') }}">Продължи пазаруването</a></div></div></section>
@endsection
