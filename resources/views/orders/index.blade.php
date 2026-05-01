@extends('layouts.main')

@section('title', 'Orders')

@section('content')
    <section class="command-band mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <div class="micro-label text-white-50 mb-3">Order queue</div>
                <h1 class="page-title mb-3">Orders</h1>
                <p class="page-copy mb-0">Search, filter, and open orders to continue the workflow.</p>
            </div>
            <div class="d-flex flex-wrap align-items-start gap-2">
                <a href="{{ route('products.catalog') }}" class="btn-soft">
                    <i class="fa-solid fa-store"></i>
                    Catalog
                </a>
                <a href="{{ route('orders.create') }}" class="btn-gloss">
                    <i class="fa-solid fa-plus"></i>
                    Create Order
                </a>
            </div>
        </div>
    </section>

    <section class="row g-3 mb-4">
        @foreach ($statuses as $status => $label)
            <div class="col-sm-6 col-lg-3">
                <div class="stat-tile {{ match ($status) {
                    \App\Models\Order::STATUS_PENDING => 'accent-amber',
                    \App\Models\Order::STATUS_PROCESSED => 'accent-indigo',
                    \App\Models\Order::STATUS_SHIPPED => 'accent-cyan',
                    default => 'accent-forest',
                } }}">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <div class="tile-label">{{ $label }}</div>
                            <div class="tile-value">{{ $totalsByStatus[$status] ?? 0 }}</div>
                        </div>
                        <span class="stat-icon">
                            <i class="fa-solid {{ match ($status) {
                                \App\Models\Order::STATUS_PENDING => 'fa-clock',
                                \App\Models\Order::STATUS_PROCESSED => 'fa-gears',
                                \App\Models\Order::STATUS_SHIPPED => 'fa-truck-fast',
                                default => 'fa-circle-check',
                            } }}"></i>
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <section class="table-panel">
        <form method="GET" action="{{ route('orders.index') }}" class="row g-3 align-items-end mb-4">
            <div class="col-md-6">
                <label class="form-label" for="q">Search</label>
                <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Order number, customer, or email">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $status => $label)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn-gloss flex-fill" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
                <a class="btn-soft" href="{{ route('orders.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="app-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th class="text-end">Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <span class="entity-title">{{ $order->order_number }}</span>
                                <span class="entity-subtitle">{{ $order->created_at->format('M j, Y g:i A') }}</span>
                            </td>
                            <td>
                                {{ $order->customer->name }}
                                <span class="entity-subtitle">{{ $order->customer->company }}</span>
                            </td>
                            <td><span class="status-pill status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                            <td style="min-width: 130px;">
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $order->workflow_percent }}%"></div>
                                </div>
                            </td>
                            <td class="text-end fw-bold">${{ number_format($order->total, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('orders.show', $order) }}" class="btn-soft">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center muted-copy py-4">No matching orders were found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    </section>
@endsection
