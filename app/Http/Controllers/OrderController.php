<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('customer')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');

                $query->where(function ($query) use ($term) {
                    $query->where('order_number', 'like', "%{$term}%")
                        ->orWhereHas('customer', function ($query) use ($term) {
                            $query->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%");
                        });
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'statuses' => Order::statuses(),
            'totalsByStatus' => Order::query()->selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status'),
        ]);
    }

    public function create(Request $request): View
    {
        return view('orders.create', [
            'customers' => Customer::query()->orderBy('name')->get(),
            'products' => Product::query()->where('is_active', true)->orderBy('name')->get(),
            'preselectedProductId' => $request->integer('product') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:40'],
            'shipping_fee' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:250'],
        ]);

        $items = collect($validated['items'])->values();
        $products = Product::query()->whereIn('id', $items->pluck('product_id'))->get()->keyBy('id');

        $this->validateProductsForOrder($items, $products);

        $discountPercent = (float) ($validated['discount_percent'] ?? 0);
        $shippingFee = (float) ($validated['shipping_fee'] ?? 0);
        $summary = $this->calculateOrderSummary($items, $products, $discountPercent, $shippingFee);

        $order = DB::transaction(function () use ($validated, $items, $products, $summary, $discountPercent, $shippingFee) {
            $order = Order::query()->create([
                'customer_id' => $validated['customer_id'],
                'order_number' => $this->nextOrderNumber(),
                'status' => Order::STATUS_PENDING,
                'subtotal' => $summary['subtotal'],
                'discount_percent' => $discountPercent,
                'discount_amount' => $summary['discount_amount'],
                'tax_amount' => $summary['tax_amount'],
                'shipping_fee' => $shippingFee,
                'total' => $summary['total'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->unit_price,
                    'line_total' => $product->unit_price * $item['quantity'],
                ]);
            }

            $order->payments()->create([
                'method' => 'invoice',
                'status' => 'pending',
                'amount' => $summary['total'],
            ]);

            $order->histories()->create([
                'from_status' => null,
                'to_status' => Order::STATUS_PENDING,
                'changed_by' => 'Sales desk',
                'note' => 'Order created and waiting for processing.',
            ]);

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} was created.");
    }

    public function show(Order $order): View
    {
        return view('orders.show', [
            'order' => $order->load(['customer', 'items.product', 'payments', 'histories']),
            'nextStatuses' => $order->allowedNextStatuses(),
        ]);
    }

    public function process(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateTransitionRequest($request);

        $this->transition($order, Order::STATUS_PROCESSED, $validated['changed_by'], $validated['note'] ?? null, true);

        return back()->with('success', "{$order->order_number} moved to processed. Stock was deducted.");
    }

    public function ship(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateTransitionRequest($request);

        $this->transition($order, Order::STATUS_SHIPPED, $validated['changed_by'], $validated['note'] ?? null);

        return back()->with('success', "{$order->order_number} was marked as shipped.");
    }

    public function deliver(Request $request, Order $order): RedirectResponse
    {
        $validated = $this->validateTransitionRequest($request);

        $this->transition($order, Order::STATUS_DELIVERED, $validated['changed_by'], $validated['note'] ?? null);

        return back()->with('success', "{$order->order_number} was delivered.");
    }

    private function validateTransitionRequest(Request $request): array
    {
        return $request->validate([
            'changed_by' => ['required', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function transition(Order $order, string $nextStatus, string $changedBy, ?string $note, bool $deductStock = false): void
    {
        if (! $order->canTransitionTo($nextStatus)) {
            throw ValidationException::withMessages([
                'status' => "Invalid workflow transition from {$order->status_label} to {$nextStatus}.",
            ]);
        }

        DB::transaction(function () use ($order, $nextStatus, $changedBy, $note, $deductStock) {
            $order->loadMissing('items.product');
            $fromStatus = $order->status;

            if ($deductStock) {
                foreach ($order->items as $item) {
                    $product = Product::query()->lockForUpdate()->find($item->product_id);

                    if (! $product || $product->stock_quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'stock' => "Not enough stock to process {$item->product->name}.",
                        ]);
                    }

                    $product->decrement('stock_quantity', $item->quantity);
                }

                $order->payments()->latest()->first()?->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'reference' => 'INV-'.$order->order_number,
                ]);
            }

            $timestamps = [
                Order::STATUS_PROCESSED => 'processed_at',
                Order::STATUS_SHIPPED => 'shipped_at',
                Order::STATUS_DELIVERED => 'delivered_at',
            ];

            $order->forceFill([
                'status' => $nextStatus,
                $timestamps[$nextStatus] => now(),
            ])->save();

            $order->histories()->create([
                'from_status' => $fromStatus,
                'to_status' => $nextStatus,
                'changed_by' => $changedBy,
                'note' => $note ?: "Status changed to {$nextStatus}.",
            ]);
        });
    }

    private function validateProductsForOrder($items, $products): void
    {
        foreach ($items as $item) {
            $product = $products->get((int) $item['product_id']);

            if (! $product || ! $product->is_active) {
                throw ValidationException::withMessages([
                    'items' => 'One selected product is unavailable.',
                ]);
            }

            if ($product->stock_quantity < $item['quantity']) {
                throw ValidationException::withMessages([
                    'items' => "{$product->name} only has {$product->stock_quantity} units available.",
                ]);
            }
        }
    }

    private function calculateOrderSummary($items, $products, float $discountPercent, float $shippingFee): array
    {
        $subtotal = $items->sum(function ($item) use ($products) {
            $product = $products->get((int) $item['product_id']);

            return $product->unit_price * $item['quantity'];
        });

        $discountAmount = round($subtotal * ($discountPercent / 100), 2);
        $taxableAmount = $subtotal - $discountAmount;
        $taxAmount = round($taxableAmount * 0.13, 2);

        return [
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $taxAmount,
            'total' => round($taxableAmount + $taxAmount + $shippingFee, 2),
        ];
    }

    private function nextOrderNumber(): string
    {
        $sequence = Order::query()->whereDate('created_at', today())->count() + 1;

        return 'ORD-'.now()->format('Ymd').'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}
