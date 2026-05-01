@extends('layouts.main')

@section('title', 'Create Order')

@section('content')
    <section class="command-band mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between gap-4">
            <div>
                <div class="micro-label text-white-50 mb-3">New customer order</div>
                <h1 class="page-title mb-3">Create Order</h1>
                <p class="page-copy mb-0">The server validates stock, duplicate products, discount limits, and required customer details.</p>
            </div>
            <a href="{{ route('products.catalog') }}" class="btn-soft align-self-start">
                <i class="fa-solid fa-store"></i>
                Browse Catalog
            </a>
        </div>
    </section>

    <form method="POST" action="{{ route('orders.store') }}" class="form-panel" id="orderForm">
        @csrf

        <div class="row g-4">
            <div class="col-lg-8">
                <h2 class="h4 fw-bold mb-3">Order Details</h2>

                <div class="mb-3">
                    <label class="form-label" for="customer_id">Customer</label>
                    <select class="form-select" id="customer_id" name="customer_id" required>
                        <option value="">Select customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }} - {{ $customer->company }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="lineItems" class="d-grid gap-3">
                    @php $oldItems = old('items', [['product_id' => $preselectedProductId ?? '', 'quantity' => 1]]); @endphp
                    @foreach ($oldItems as $index => $item)
                        <div class="line-item">
                            <div>
                                <label class="form-label">Product</label>
                                <select class="form-select product-select" name="items[{{ $index }}][product_id]" required>
                                    <option value="">Select product</option>
                                    @foreach ($products as $product)
                                        <option
                                            value="{{ $product->id }}"
                                            data-price="{{ $product->unit_price }}"
                                            data-stock="{{ $product->stock_quantity }}"
                                            @selected(($item['product_id'] ?? '') == $product->id)
                                        >
                                            {{ $product->sku }} - {{ $product->name }} | {{ $product->catalog_category }} (${{ number_format($product->unit_price, 2) }}, {{ $product->stock_quantity }} in stock)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Quantity</label>
                                <input class="form-control quantity-input" type="number" min="1" max="250" name="items[{{ $index }}][quantity]" value="{{ $item['quantity'] ?? 1 }}" required>
                            </div>
                            <button class="btn-danger-soft remove-line" type="button" aria-label="Remove line"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    @endforeach
                </div>

                <button class="btn-soft mt-3" type="button" id="addLine"><i class="fa-solid fa-plus"></i> Add Product</button>

                <div class="row g-3 mt-4">
                    <div class="col-md-4">
                        <label class="form-label" for="discount_percent">Discount %</label>
                        <input class="form-control" id="discount_percent" name="discount_percent" type="number" min="0" max="40" step="0.01" value="{{ old('discount_percent', 0) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="shipping_fee">Shipping Fee</label>
                        <input class="form-control" id="shipping_fee" name="shipping_fee" type="number" min="0" step="0.01" value="{{ old('shipping_fee', 25) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="notes">Internal Notes</label>
                        <input class="form-control" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Optional">
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="glass-panel">
                    <h2 class="h4 fw-bold mb-3">Live Estimate</h2>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="muted-copy">Subtotal</span>
                        <strong id="subtotal">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="muted-copy">Discount</span>
                        <strong id="discount">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="muted-copy">HST 13%</span>
                        <strong id="tax">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="muted-copy">Shipping</span>
                        <strong id="shipping">$0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-3">
                        <span class="tile-label">Total</span>
                        <strong class="h3 mb-0" id="total">$0.00</strong>
                    </div>
                    <button class="btn-gloss w-100 mt-4" type="submit"><i class="fa-solid fa-paper-plane"></i> Submit Order</button>
                </div>
            </div>
        </div>
    </form>

    <template id="lineTemplate">
        <div class="line-item">
            <div>
                <label class="form-label">Product</label>
                <select class="form-select product-select" required>
                    <option value="">Select product</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->unit_price }}" data-stock="{{ $product->stock_quantity }}">
                            {{ $product->sku }} - {{ $product->name }} | {{ $product->catalog_category }} (${{ number_format($product->unit_price, 2) }}, {{ $product->stock_quantity }} in stock)
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Quantity</label>
                <input class="form-control quantity-input" type="number" min="1" max="250" value="1" required>
            </div>
            <button class="btn-danger-soft remove-line" type="button" aria-label="Remove line"><i class="fa-solid fa-xmark"></i></button>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        const lineItems = document.getElementById('lineItems');
        const lineTemplate = document.getElementById('lineTemplate');
        const money = new Intl.NumberFormat('en-CA', { style: 'currency', currency: 'CAD' });

        function updateLineNames() {
            lineItems.querySelectorAll('.line-item').forEach((line, index) => {
                line.querySelector('.product-select').name = `items[${index}][product_id]`;
                line.querySelector('.quantity-input').name = `items[${index}][quantity]`;
            });
        }

        function calculateTotals() {
            let subtotal = 0;

            lineItems.querySelectorAll('.line-item').forEach((line) => {
                const selected = line.querySelector('.product-select').selectedOptions[0];
                const quantity = Number(line.querySelector('.quantity-input').value || 0);
                subtotal += Number(selected?.dataset.price || 0) * quantity;
            });

            const discountPercent = Number(document.getElementById('discount_percent').value || 0);
            const shipping = Number(document.getElementById('shipping_fee').value || 0);
            const discount = subtotal * (discountPercent / 100);
            const tax = (subtotal - discount) * 0.13;
            const total = subtotal - discount + tax + shipping;

            document.getElementById('subtotal').textContent = money.format(subtotal);
            document.getElementById('discount').textContent = money.format(discount);
            document.getElementById('tax').textContent = money.format(tax);
            document.getElementById('shipping').textContent = money.format(shipping);
            document.getElementById('total').textContent = money.format(total);
        }

        document.getElementById('addLine').addEventListener('click', () => {
            const clone = lineTemplate.content.cloneNode(true);
            lineItems.appendChild(clone);
            updateLineNames();
            calculateTotals();
        });

        lineItems.addEventListener('click', (event) => {
            if (!event.target.closest('.remove-line')) {
                return;
            }

            if (lineItems.querySelectorAll('.line-item').length > 1) {
                event.target.closest('.line-item').remove();
                updateLineNames();
                calculateTotals();
            }
        });

        document.getElementById('orderForm').addEventListener('input', calculateTotals);
        updateLineNames();
        calculateTotals();
    </script>
@endpush
