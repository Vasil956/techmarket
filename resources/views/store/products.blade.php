@extends('layouts.app')

@section('title','Продукти')

@section('content')
<section class="section">
    <div class="container">
        <h1>Продукти</h1>

        <form class="filters">
            <input
                class="input"
                style="max-width:320px"
                name="q"
                placeholder="Търси продукт или марка"
                value="{{ request('q') }}"
            >

            <select style="max-width:260px" name="category">
                <option value="">Всички категории</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->slug }}"
                        @selected(request('category') === $category->slug)
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button class="btn">Филтрирай</button>
        </form>

        <div class="grid cards">
            @forelse($products as $product)
                @include('store._product-card', ['product' => $product])
            @empty
                <div class="card">Няма намерени продукти.</div>
            @endforelse
        </div>

        @if ($products->hasPages())
            <div class="pager">
                @if ($products->onFirstPage())
                    <span class="pager-btn disabled">‹ Previous</span>
                @else
                    <a class="pager-btn" href="{{ $products->previousPageUrl() }}" rel="prev">
                        ‹ Previous
                    </a>
                @endif

                <span class="pager-info">
                    Страница {{ $products->currentPage() }} от {{ $products->lastPage() }}
                </span>

                @if ($products->hasMorePages())
                    <a class="pager-btn" href="{{ $products->nextPageUrl() }}" rel="next">
                        Next ›
                    </a>
                @else
                    <span class="pager-btn disabled">Next ›</span>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection