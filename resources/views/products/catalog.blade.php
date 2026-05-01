@extends('layouts.main')

@section('title', 'Product Catalog')

@section('content')
    <section class="command-band mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <div class="micro-label text-white-50 mb-3">Things to buy</div>
                <h1 class="page-title mb-3">Product Catalog</h1>
                <p class="page-copy mb-0">
                    Browse buyable operations gear, compare stock, and jump straight into a customer order with the item
                    already selected.
                </p>
                <div class="metric-strip mt-4">
                    @foreach ($categories as $category => $count)
                        <div>
                            <span class="micro-label text-white-50">{{ $category }}</span>
                            <span class="metric-value">{{ $count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            <a href="{{ route('orders.create') }}" class="btn-gloss align-self-start">
                <i class="fa-solid fa-cart-plus"></i>
                Build Custom Order
            </a>
        </div>
    </section>

    <form method="GET" action="{{ route('products.catalog') }}" class="search-surface row g-3 align-items-end mb-4">
        <div class="col-md-9">
            <label class="form-label" for="q">Search Catalog</label>
            <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Try scanner, shipping, security, SKU...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn-gloss flex-fill" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
            <a class="btn-soft" href="{{ route('products.catalog') }}">Reset</a>
        </div>
    </form>

    <section class="catalog-grid">
        @forelse ($products as $product)
            <article class="catalog-card">
                <div class="catalog-card-media d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="micro-label text-white-50 mb-2">{{ $product->catalog_category }}</div>
                        <h2 class="h5 fw-bold mb-0">{{ $product->name }}</h2>
                    </div>
                    <span class="product-icon"><i class="fa-solid {{ $product->catalog_icon }}"></i></span>
                </div>
                <div class="catalog-card-body">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <span class="status-pill stock-{{ $product->stock_state }}">{{ $product->stock_label }}</span>
                        <strong class="h4 mb-0">${{ number_format($product->unit_price, 2) }}</strong>
                    </div>
                    <p class="muted-copy flex-grow-1">{{ $product->description }}</p>
                    <div class="d-flex justify-content-between align-items-center gap-3 pt-3 border-top">
                        <span>
                            <strong>{{ $product->sku }}</strong>
                            <span class="entity-subtitle">{{ $product->stock_quantity }} in stock</span>
                        </span>
                        <a href="{{ route('orders.create', ['product' => $product->id]) }}" class="btn-gloss">
                            <i class="fa-solid fa-plus"></i>
                            Add
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="table-panel">
                <p class="muted-copy text-center mb-0">No matching catalog products were found.</p>
            </div>
        @endforelse
    </section>
@endsection
