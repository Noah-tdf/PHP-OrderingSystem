<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderProcessingSeeder extends Seeder
{
    public function run(): void
    {
        $customers = collect([
            ['name' => 'Avery Stone', 'email' => 'avery@northline.test', 'phone' => '416-555-0101', 'company' => 'Northline Studio', 'city' => 'Toronto', 'credit_limit' => 12000],
            ['name' => 'Maya Chen', 'email' => 'maya@brighttable.test', 'phone' => '416-555-0102', 'company' => 'Bright Table Co.', 'city' => 'Mississauga', 'credit_limit' => 8500],
            ['name' => 'Logan Patel', 'email' => 'logan@urbancrate.test', 'phone' => '416-555-0103', 'company' => 'Urban Crate', 'city' => 'Brampton', 'credit_limit' => 15000],
            ['name' => 'Sofia Ramos', 'email' => 'sofia@papertrail.test', 'phone' => '416-555-0104', 'company' => 'Papertrail Supply', 'city' => 'Hamilton', 'credit_limit' => 6700],
            ['name' => 'Noah Brooks', 'email' => 'noah@atlasretail.test', 'phone' => '416-555-0105', 'company' => 'Atlas Retail', 'city' => 'Markham', 'credit_limit' => 9800],
            ['name' => 'Priya Singh', 'email' => 'priya@maplemarket.test', 'phone' => '416-555-0106', 'company' => 'Maple Market', 'city' => 'Oakville', 'credit_limit' => 11200],
            ['name' => 'Ethan Wright', 'email' => 'ethan@shipshape.test', 'phone' => '416-555-0107', 'company' => 'Shipshape Goods', 'city' => 'Vaughan', 'credit_limit' => 13400],
            ['name' => 'Camila Torres', 'email' => 'camila@greenaisle.test', 'phone' => '416-555-0108', 'company' => 'Green Aisle', 'city' => 'Etobicoke', 'credit_limit' => 7600],
            ['name' => 'Jordan Lee', 'email' => 'jordan@swiftstock.test', 'phone' => '416-555-0109', 'company' => 'Swift Stockroom', 'city' => 'Scarborough', 'credit_limit' => 14250],
            ['name' => 'Harper Mills', 'email' => 'harper@checkoutclub.test', 'phone' => '416-555-0110', 'company' => 'Checkout Club', 'city' => 'Toronto', 'credit_limit' => 9100],
        ])->map(fn ($customer) => Customer::query()->updateOrCreate(['email' => $customer['email']], $customer));

        $products = collect([
            ['sku' => 'OPS-100', 'name' => 'Glossy POS Terminal', 'description' => 'Counter-ready sales terminal with receipt printer support.', 'unit_price' => 649.00, 'stock_quantity' => 18, 'reorder_level' => 5],
            ['sku' => 'OPS-205', 'name' => 'Wireless Barcode Scanner', 'description' => 'Bluetooth scanner for warehouse and front-counter teams.', 'unit_price' => 189.50, 'stock_quantity' => 32, 'reorder_level' => 8],
            ['sku' => 'OPS-310', 'name' => 'Thermal Label Printer', 'description' => 'Compact label printer for shipping and shelf labeling.', 'unit_price' => 279.99, 'stock_quantity' => 9, 'reorder_level' => 6],
            ['sku' => 'OPS-415', 'name' => 'Inventory Tablet Kit', 'description' => 'Rugged tablet bundle for picking and stock checks.', 'unit_price' => 799.00, 'stock_quantity' => 4, 'reorder_level' => 5],
            ['sku' => 'OPS-520', 'name' => 'Fulfillment Cart', 'description' => 'Modular cart for order staging and packing.', 'unit_price' => 425.75, 'stock_quantity' => 12, 'reorder_level' => 4],
            ['sku' => 'OPS-630', 'name' => 'Shipping Scale', 'description' => 'USB shipping scale with commercial-grade readout.', 'unit_price' => 139.95, 'stock_quantity' => 27, 'reorder_level' => 7],
            ['sku' => 'OPS-710', 'name' => 'Smart Receipt Printer', 'description' => 'Fast receipt printer with USB, ethernet, and cutter support.', 'unit_price' => 219.00, 'stock_quantity' => 22, 'reorder_level' => 6],
            ['sku' => 'OPS-720', 'name' => 'Cash Drawer Pro', 'description' => 'Heavy-duty cash drawer with printer-triggered release.', 'unit_price' => 169.00, 'stock_quantity' => 16, 'reorder_level' => 5],
            ['sku' => 'OPS-730', 'name' => 'Customer Display Pole', 'description' => 'Bright checkout display for prices, totals, and loyalty prompts.', 'unit_price' => 129.95, 'stock_quantity' => 19, 'reorder_level' => 5],
            ['sku' => 'OPS-810', 'name' => 'Packing Station Bundle', 'description' => 'Table, mat, tape dispenser, and bin rails for order packing.', 'unit_price' => 899.00, 'stock_quantity' => 7, 'reorder_level' => 3],
            ['sku' => 'OPS-820', 'name' => 'Heavy Duty Shelf Rack', 'description' => 'Adjustable warehouse shelf rack rated for high-turn inventory.', 'unit_price' => 349.00, 'stock_quantity' => 10, 'reorder_level' => 4],
            ['sku' => 'OPS-830', 'name' => 'Color Pick Bins', 'description' => 'Set of 24 color-coded bins for fast order picking.', 'unit_price' => 96.50, 'stock_quantity' => 35, 'reorder_level' => 10],
            ['sku' => 'OPS-840', 'name' => 'Mobile Inventory Scanner Dock', 'description' => 'Charging dock for scanner teams working multiple shifts.', 'unit_price' => 88.75, 'stock_quantity' => 24, 'reorder_level' => 8],
            ['sku' => 'OPS-910', 'name' => 'Branded Shipping Boxes', 'description' => 'Bundle of 100 durable mailer boxes for finished orders.', 'unit_price' => 74.99, 'stock_quantity' => 45, 'reorder_level' => 15],
            ['sku' => 'OPS-920', 'name' => 'Eco Bubble Mailers', 'description' => 'Recyclable padded mailers for small accessory shipments.', 'unit_price' => 52.25, 'stock_quantity' => 52, 'reorder_level' => 18],
            ['sku' => 'OPS-930', 'name' => 'Packing Tape Case', 'description' => 'Case of 36 clear tape rolls for busy fulfillment days.', 'unit_price' => 67.40, 'stock_quantity' => 31, 'reorder_level' => 12],
            ['sku' => 'OPS-940', 'name' => 'Digital Freight Scale', 'description' => 'Floor scale for larger boxes and warehouse shipments.', 'unit_price' => 489.00, 'stock_quantity' => 6, 'reorder_level' => 3],
            ['sku' => 'OPS-950', 'name' => 'Security Camera Kit', 'description' => 'Four-camera kit for stockroom and receiving-area visibility.', 'unit_price' => 579.00, 'stock_quantity' => 5, 'reorder_level' => 3],
            ['sku' => 'OPS-960', 'name' => 'Smart Cabinet Lock', 'description' => 'Keypad lock for controlled access to high-value inventory.', 'unit_price' => 118.00, 'stock_quantity' => 13, 'reorder_level' => 5],
            ['sku' => 'OPS-970', 'name' => 'Staff Badge Printer', 'description' => 'ID badge printer for operations, warehouse, and seasonal staff.', 'unit_price' => 399.00, 'stock_quantity' => 8, 'reorder_level' => 4],
            ['sku' => 'OPS-980', 'name' => 'Countertop Payment Stand', 'description' => 'Adjustable stand for customer-facing payment terminals.', 'unit_price' => 79.95, 'stock_quantity' => 29, 'reorder_level' => 9],
            ['sku' => 'OPS-990', 'name' => 'Returns Inspection Kit', 'description' => 'Light, magnifier, tags, and bins for checking returned goods.', 'unit_price' => 144.00, 'stock_quantity' => 11, 'reorder_level' => 5],
        ])->map(fn ($product) => Product::query()->updateOrCreate(['sku' => $product['sku']], $product));

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0001',
            customer: $customers[0],
            status: Order::STATUS_PENDING,
            items: [
                [$products[0], 1],
                [$products[1], 2],
            ],
            discountPercent: 5,
            shippingFee: 25,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0002',
            customer: $customers[2],
            status: Order::STATUS_PROCESSED,
            items: [
                [$products[2], 2],
                [$products[5], 1],
            ],
            discountPercent: 10,
            shippingFee: 35,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0003',
            customer: $customers[3],
            status: Order::STATUS_SHIPPED,
            items: [
                [$products[4], 1],
                [$products[1], 1],
            ],
            discountPercent: 0,
            shippingFee: 18,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0004',
            customer: $customers[1],
            status: Order::STATUS_DELIVERED,
            items: [
                [$products[5], 3],
            ],
            discountPercent: 3,
            shippingFee: 12,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0005',
            customer: $customers[5],
            status: Order::STATUS_PENDING,
            items: [
                [$products[9], 1],
                [$products[13], 2],
                [$products[15], 4],
            ],
            discountPercent: 8,
            shippingFee: 42,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0006',
            customer: $customers[6],
            status: Order::STATUS_PROCESSED,
            items: [
                [$products[10], 2],
                [$products[11], 4],
                [$products[16], 1],
            ],
            discountPercent: 12,
            shippingFee: 65,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0007',
            customer: $customers[7],
            status: Order::STATUS_SHIPPED,
            items: [
                [$products[6], 2],
                [$products[7], 1],
                [$products[8], 1],
            ],
            discountPercent: 5,
            shippingFee: 28,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0008',
            customer: $customers[8],
            status: Order::STATUS_DELIVERED,
            items: [
                [$products[17], 1],
                [$products[18], 2],
                [$products[20], 2],
            ],
            discountPercent: 15,
            shippingFee: 55,
        );

        $this->createDemoOrder(
            orderNumber: 'ORD-20260430-0009',
            customer: $customers[9],
            status: Order::STATUS_PENDING,
            items: [
                [$products[0], 1],
                [$products[21], 3],
                [$products[12], 1],
            ],
            discountPercent: 0,
            shippingFee: 30,
        );
    }

    private function createDemoOrder(string $orderNumber, Customer $customer, string $status, array $items, float $discountPercent, float $shippingFee): void
    {
        $subtotal = collect($items)->sum(fn ($item) => $item[0]->unit_price * $item[1]);
        $discountAmount = round($subtotal * ($discountPercent / 100), 2);
        $taxAmount = round(($subtotal - $discountAmount) * 0.13, 2);
        $total = round($subtotal - $discountAmount + $taxAmount + $shippingFee, 2);

        $order = Order::query()->updateOrCreate(
            ['order_number' => $orderNumber],
            [
                'customer_id' => $customer->id,
                'status' => $status,
                'subtotal' => $subtotal,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'notes' => 'Seeded demonstration order for the workflow presentation.',
                'processed_at' => in_array($status, [Order::STATUS_PROCESSED, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED], true) ? now()->subDays(2) : null,
                'shipped_at' => in_array($status, [Order::STATUS_SHIPPED, Order::STATUS_DELIVERED], true) ? now()->subDay() : null,
                'delivered_at' => $status === Order::STATUS_DELIVERED ? now() : null,
            ]
        );

        $order->items()->delete();

        foreach ($items as [$product, $quantity]) {
            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $product->unit_price,
                'line_total' => $product->unit_price * $quantity,
            ]);
        }

        $order->payments()->updateOrCreate(
            ['method' => 'invoice'],
            [
                'status' => $status === Order::STATUS_PENDING ? 'pending' : 'paid',
                'amount' => $total,
                'paid_at' => $status === Order::STATUS_PENDING ? null : now()->subDays(2),
                'reference' => $status === Order::STATUS_PENDING ? null : 'INV-'.$orderNumber,
            ]
        );

        $order->histories()->delete();
        $order->histories()->create([
            'from_status' => null,
            'to_status' => Order::STATUS_PENDING,
            'changed_by' => 'Sales desk',
            'note' => 'Demo order created.',
        ]);

        foreach ([Order::STATUS_PROCESSED, Order::STATUS_SHIPPED, Order::STATUS_DELIVERED] as $workflowStatus) {
            if (array_search($workflowStatus, array_keys(Order::statuses()), true) <= array_search($status, array_keys(Order::statuses()), true)) {
                $order->histories()->create([
                    'from_status' => $workflowStatus === Order::STATUS_PROCESSED ? Order::STATUS_PENDING : ($workflowStatus === Order::STATUS_SHIPPED ? Order::STATUS_PROCESSED : Order::STATUS_SHIPPED),
                    'to_status' => $workflowStatus,
                    'changed_by' => 'Operations lead',
                    'note' => "Demo transition to {$workflowStatus}.",
                ]);
            }
        }
    }
}
