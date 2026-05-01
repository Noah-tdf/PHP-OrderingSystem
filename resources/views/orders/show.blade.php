@extends('layouts.main')

@section('title', $order->order_number)

@section('content')
    <section class="command-band mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <div class="micro-label text-white-50 mb-3">Order detail</div>
                <h1 class="page-title mb-3">{{ $order->order_number }}</h1>
                <p class="page-copy mb-0">
                    {{ $order->customer->name }} at {{ $order->customer->company ?? 'Independent customer' }}.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-start gap-2">
                <a href="{{ route('orders.create') }}" class="btn-soft">
                    <i class="fa-solid fa-plus"></i>
                    New Order
                </a>
                <span class="status-pill status-{{ $order->status }}">{{ $order->status_label }}</span>
            </div>
        </div>
    </section>

    <section class="row g-4">
        <div class="col-lg-8">
            <div class="workflow-panel mb-4">
                <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Workflow</h2>
                        <p class="muted-copy mb-0">Valid path: pending to processed to shipped to delivered.</p>
                    </div>
                    <strong>{{ $order->workflow_percent }}%</strong>
                </div>
                <div class="progress mb-3">
                    <div class="progress-bar" style="width: {{ $order->workflow_percent }}%"></div>
                </div>
                <div class="workflow-track">
                    @foreach (\App\Models\Order::statuses() as $status => $label)
                        <div class="workflow-step {{ array_search($status, array_keys(\App\Models\Order::statuses()), true) <= array_search($order->status, array_keys(\App\Models\Order::statuses()), true) ? 'active' : '' }}">
                            {{ $label }}
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="table-panel mb-4">
                <h2 class="h4 fw-bold mb-3">Items</h2>
                <div class="table-responsive">
                    <table class="app-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>
                                        <span class="entity-title">{{ $item->product->name }}</span>
                                        <span class="entity-subtitle">{{ $item->product->sku }} | Current stock: {{ $item->product->stock_quantity }}</span>
                                    </td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end fw-bold">${{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="workflow-panel">
                <h2 class="h4 fw-bold mb-3">Status History</h2>
                <div class="timeline">
                    @foreach ($order->histories as $history)
                        <div class="timeline-item">
                            <div class="d-flex justify-content-between gap-3">
                                <strong>{{ ucfirst($history->from_status ?? 'created') }} to {{ ucfirst($history->to_status) }}</strong>
                                <span class="muted-copy">{{ optional($history->created_at)->format('M j, Y g:i A') }}</span>
                            </div>
                            <div class="muted-copy">{{ $history->note }}</div>
                            <div class="micro-label mt-1">Changed by {{ $history->changed_by }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="glass-panel mb-4">
                <h2 class="h4 fw-bold mb-3">Financial Summary</h2>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="muted-copy">Subtotal</span>
                    <strong>${{ number_format($order->subtotal, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="muted-copy">Discount ({{ number_format($order->discount_percent, 2) }}%)</span>
                    <strong>-${{ number_format($order->discount_amount, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="muted-copy">HST</span>
                    <strong>${{ number_format($order->tax_amount, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom">
                    <span class="muted-copy">Shipping</span>
                    <strong>${{ number_format($order->shipping_fee, 2) }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center pt-3">
                    <span class="tile-label">Total</span>
                    <strong class="h3 mb-0">${{ number_format($order->total, 2) }}</strong>
                </div>
            </div>

            <div class="glass-panel mb-4">
                <h2 class="h4 fw-bold mb-3">Next Action</h2>
                @if ($order->canTransitionTo(\App\Models\Order::STATUS_PROCESSED))
                    <form method="POST" action="{{ route('orders.process', $order) }}" class="d-grid gap-3">
                        @csrf
                        <input class="form-control" name="changed_by" value="{{ old('changed_by', 'Operations lead') }}" required>
                        <textarea class="form-control" name="note" rows="3" placeholder="Processing note"></textarea>
                        <button class="btn-gloss" type="submit"><i class="fa-solid fa-gears"></i> Process Order</button>
                    </form>
                @elseif ($order->canTransitionTo(\App\Models\Order::STATUS_SHIPPED))
                    <form method="POST" action="{{ route('orders.ship', $order) }}" class="d-grid gap-3">
                        @csrf
                        <input class="form-control" name="changed_by" value="{{ old('changed_by', 'Warehouse lead') }}" required>
                        <textarea class="form-control" name="note" rows="3" placeholder="Shipping note"></textarea>
                        <button class="btn-gloss" type="submit"><i class="fa-solid fa-truck-fast"></i> Mark Shipped</button>
                    </form>
                @elseif ($order->canTransitionTo(\App\Models\Order::STATUS_DELIVERED))
                    <form method="POST" action="{{ route('orders.deliver', $order) }}" class="d-grid gap-3">
                        @csrf
                        <input class="form-control" name="changed_by" value="{{ old('changed_by', 'Customer service') }}" required>
                        <textarea class="form-control" name="note" rows="3" placeholder="Delivery note"></textarea>
                        <button class="btn-gloss" type="submit"><i class="fa-solid fa-circle-check"></i> Mark Delivered</button>
                    </form>
                @else
                    <p class="muted-copy mb-0">This order is delivered and has no remaining workflow actions.</p>
                @endif
            </div>

            <div class="glass-panel">
                <h2 class="h4 fw-bold mb-3">Customer</h2>
                <div class="entity-title">{{ $order->customer->name }}</div>
                <span class="entity-subtitle">{{ $order->customer->email }}</span>
                <span class="entity-subtitle">{{ $order->customer->phone }}</span>
                <span class="entity-subtitle">{{ $order->customer->city }}</span>
                @if ($order->notes)
                    <hr>
                    <div class="micro-label mb-2">Notes</div>
                    <p class="muted-copy mb-0">{{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </section>
@endsection
