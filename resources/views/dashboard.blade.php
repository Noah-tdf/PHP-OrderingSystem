@extends('layouts.main')

@section('title', '67 Supply Co. Dashboard')

@section('content')
    <section class="command-band mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <div class="micro-label text-white-50 mb-3">Operations supply store</div>
                <h1 class="page-title mb-3">67 Supply Co.</h1>
                <p class="page-copy mb-0">
                    Create customer orders, shop the catalog, validate inventory, calculate totals, and move each order
                    through the protected pending to delivered workflow.
                </p>
                <div class="metric-strip mt-4">
                    <div>
                        <span class="micro-label text-white-50">Products</span>
                        <span class="metric-value">{{ $productCount }}</span>
                    </div>
                    <div>
                        <span class="micro-label text-white-50">Open revenue</span>
                        <span class="metric-value">${{ number_format($openRevenue, 0) }}</span>
                    </div>
                    <div>
                        <span class="micro-label text-white-50">Inventory value</span>
                        <span class="metric-value">${{ number_format($inventoryValue, 0) }}</span>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-start gap-2">
                <a href="{{ route('products.catalog') }}" class="btn-gloss">
                    <i class="fa-solid fa-store"></i>
                    Browse Catalog
                </a>
                <a href="{{ route('orders.create') }}" class="btn-soft">
                    <i class="fa-solid fa-plus"></i>
                    New Order
                </a>
                <a href="{{ route('orders.index') }}" class="btn-soft">
                    <i class="fa-solid fa-list-check"></i>
                    Review Queue
                </a>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stat-tile accent-cyan">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="tile-label">Total orders</div>
                        <div class="tile-value">{{ $totalOrders }}</div>
                    </div>
                    <span class="stat-icon"><i class="fa-solid fa-receipt"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-tile accent-amber">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="tile-label">Pending approval</div>
                        <div class="tile-value">{{ $pendingOrders }}</div>
                    </div>
                    <span class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-tile accent-indigo">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="tile-label">Ready to move</div>
                        <div class="tile-value">{{ $processedOrders + $shippedOrders }}</div>
                    </div>
                    <span class="stat-icon"><i class="fa-solid fa-truck-fast"></i></span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-tile accent-forest">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <div class="tile-label">Delivered revenue</div>
                        <div class="tile-value">${{ number_format($deliveredRevenue, 0) }}</div>
                    </div>
                    <span class="stat-icon"><i class="fa-solid fa-chart-line"></i></span>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4">
        <div class="col-lg-8">
            <div class="table-panel h-100">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Recent Orders</h2>
                        <p class="muted-copy mb-0">Latest activity across the order lifecycle.</p>
                    </div>
                    <a href="{{ route('orders.index') }}" class="btn-soft">All Orders</a>
                </div>

                <div class="table-responsive">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Status</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOrders as $order)
                                <tr>
                                    <td>
                                        <a class="entity-title" href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a>
                                        <span class="entity-subtitle">{{ $order->created_at->format('M j, Y') }}</span>
                                    </td>
                                    <td>{{ $order->customer->name }}</td>
                                    <td><span class="status-pill status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                                    <td class="text-end fw-bold">${{ number_format($order->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center muted-copy py-4">No orders have been created yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="workflow-panel mb-4">
                <h2 class="h4 fw-bold mb-3">Things To Do</h2>
                <div class="action-grid">
                    <a class="action-card accent-cyan" href="{{ route('products.catalog') }}">
                        <span class="action-icon"><i class="fa-solid fa-store"></i></span>
                        <span>
                            <strong class="d-block">Shop Catalog</strong>
                            <span class="entity-subtitle">Browse products and start an order.</span>
                        </span>
                    </a>
                    <a class="action-card accent-amber" href="{{ route('products.index', ['low_stock' => 1]) }}">
                        <span class="action-icon"><i class="fa-solid fa-boxes-stacked"></i></span>
                        <span>
                            <strong class="d-block">Restock</strong>
                            <span class="entity-subtitle">{{ $lowStockProducts }} products need attention.</span>
                        </span>
                    </a>
                    <a class="action-card accent-indigo" href="{{ route('orders.index', ['status' => \App\Models\Order::STATUS_PENDING]) }}">
                        <span class="action-icon"><i class="fa-solid fa-list-check"></i></span>
                        <span>
                            <strong class="d-block">Process Orders</strong>
                            <span class="entity-subtitle">{{ $pendingOrders }} waiting in queue.</span>
                        </span>
                    </a>
                    <a class="action-card accent-rose" href="{{ route('orders.create') }}">
                        <span class="action-icon"><i class="fa-solid fa-cart-plus"></i></span>
                        <span>
                            <strong class="d-block">Build Order</strong>
                            <span class="entity-subtitle">Create a custom customer order.</span>
                        </span>
                    </a>
                </div>
            </div>

            <div class="workflow-panel">
                <h2 class="h4 fw-bold mb-3">Top Stock Picks</h2>
                <div class="d-grid gap-3">
                    @foreach ($featuredProducts as $product)
                        <div class="d-flex align-items-center justify-content-between gap-3 border-bottom pb-3">
                            <div>
                                <strong>{{ $product->name }}</strong>
                                <span class="entity-subtitle">{{ $product->sku }} | {{ $product->stock_quantity }} in stock</span>
                            </div>
                            <a href="{{ route('orders.create', ['product' => $product->id]) }}" class="btn-soft">Add</a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
