@extends('layouts.main')

@section('title', 'Inventory')

@section('content')
    <section class="command-band mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <div class="micro-label text-white-50 mb-3">Stock review</div>
                <h1 class="page-title mb-3">Inventory</h1>
                <p class="page-copy mb-0">Product stock is checked when orders are created and checked again before processing.</p>
            </div>
            <a href="{{ route('orders.catalog') }}" class="btn-gloss align-self-start">
                <i class="fa-solid fa-store"></i>
                View Catalog
            </a>
        </div>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-tile accent-amber">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="tile-label">Low stock count</div>
                        <div class="tile-value">{{ $lowStockCount }}</div>
                    </div>
                    <span class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-tile accent-forest">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="tile-label">Inventory value</div>
                        <div class="tile-value">${{ number_format($inventoryValue, 2) }}</div>
                    </div>
                    <span class="stat-icon"><i class="fa-solid fa-vault"></i></span>
                </div>
            </div>
        </div>
    </section>

    <section class="table-panel">
        <form method="GET" action="{{ route('orders.inventory') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-7">
                <label class="form-label" for="q">Search Inventory</label>
                <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="SKU or product name">
            </div>
            <div class="col-md-2">
                <label class="form-label d-block" for="low_stock">Low stock</label>
                <div class="form-check pt-2">
                    <input class="form-check-input" type="checkbox" value="1" id="low_stock" name="low_stock" @checked(request()->boolean('low_stock'))>
                    <label class="form-check-label" for="low_stock">Only low</label>
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn-gloss flex-fill" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                <a class="btn-soft" href="{{ route('orders.inventory') }}">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Status</th>
                        <th class="text-end">Unit Price</th>
                        <th class="text-end">Stock</th>
                        <th class="text-end">Reorder</th>
                        <th class="text-end">Restock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <span class="entity-title">{{ $product->name }}</span>
                                <span class="entity-subtitle">{{ $product->sku }} | {{ $product->description }}</span>
                            </td>
                            <td>
                                <span class="stock-pill stock-{{ $product->stock_state }}">
                                    {{ $product->stock_state === 'healthy' ? 'Healthy' : ($product->stock_state === 'low' ? 'Low stock' : 'Out') }}
                                </span>
                            </td>
                            <td class="text-end">${{ number_format($product->unit_price, 2) }}</td>
                            <td class="text-end fw-bold">{{ $product->stock_quantity }}</td>
                            <td class="text-end">{{ $product->reorder_level }}</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('orders.restock', $product) }}" class="restock-form">
                                    @csrf
                                    <input class="form-control" type="number" name="quantity" min="1" max="500" value="{{ max($product->reorder_level * 2, 5) }}">
                                    <button class="btn-soft" type="submit">
                                        <i class="fa-solid fa-plus"></i>
                                        Add
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center muted-copy py-4">No matching products were found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </section>
@endsection
