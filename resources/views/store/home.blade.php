@extends('layouts.app')
@section('title','Начало')
@section('content')
<section class="hero"><div class="container"><h1>Открий най-новите електроуреди, лаптопи, смартфони и техника за дома на отлични цени.</h1>
<p>Пазарувай лесно и удобно от богат избор продукти.</p><a class="btn light" href="{{ route('products.index') }}">Разгледай продукти</a></div></section>
<section class="section"><div class="container"><div class="row"><h2>Категории</h2><a class="btn ghost" href="{{ route('products.index') }}">Всички</a></div><div class="grid cards">@foreach($categories as $category)<a class="card" href="{{ route('products.index', ['category'=>$category->slug]) }}"><h3>{{ $category->name }}</h3><p class="muted">{{ $category->description }}</p><strong>{{ $category->products_count }} продукта</strong></a>@endforeach</div></div></section>
<section class="section"><div class="container"><h2>Препоръчани оферти</h2><div class="grid cards">@foreach($featuredProducts as $product) @include('store._product-card', ['product'=>$product]) @endforeach</div></div></section>
<section class="section"><div class="container"><h2>Нови продукти</h2><div class="grid cards">@foreach($latestProducts as $product) @include('store._product-card', ['product'=>$product]) @endforeach</div></div></section>
@endsection
