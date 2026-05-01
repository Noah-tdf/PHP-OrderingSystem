<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $orders = Order::query()
            ->with('customer')
            ->latest()
            ->take(6)
            ->get();

        return view('dashboard', [
            'totalOrders' => Order::query()->count(),
            'pendingOrders' => Order::query()->where('status', Order::STATUS_PENDING)->count(),
            'processedOrders' => Order::query()->where('status', Order::STATUS_PROCESSED)->count(),
            'shippedOrders' => Order::query()->where('status', Order::STATUS_SHIPPED)->count(),
            'deliveredRevenue' => Order::query()->where('status', Order::STATUS_DELIVERED)->sum('total'),
            'openRevenue' => Order::query()->whereNot('status', Order::STATUS_DELIVERED)->sum('total'),
            'lowStockProducts' => Product::query()->whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
            'productCount' => Product::query()->where('is_active', true)->count(),
            'inventoryValue' => Product::query()->selectRaw('SUM(unit_price * stock_quantity) as total')->value('total') ?? 0,
            'featuredProducts' => Product::query()->where('is_active', true)->orderByDesc('stock_quantity')->take(4)->get(),
            'recentOrders' => $orders,
        ]);
    }
}
