<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%");
                });
            })
            ->when($request->boolean('low_stock'), function ($query) {
                $query->whereColumn('stock_quantity', '<=', 'reorder_level');
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'lowStockCount' => Product::query()->whereColumn('stock_quantity', '<=', 'reorder_level')->count(),
            'inventoryValue' => Product::query()->selectRaw('SUM(unit_price * stock_quantity) as total')->value('total') ?? 0,
        ]);
    }

    public function catalog(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->orderByRaw('stock_quantity <= reorder_level DESC')
            ->orderBy('name')
            ->get();

        return view('products.catalog', [
            'products' => $products,
            'categories' => $products->groupBy('catalog_category')->map->count()->sortKeys(),
            'featuredProducts' => $products->where('stock_state', 'healthy')->take(4),
        ]);
    }

    public function restock(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $product->increment('stock_quantity', $validated['quantity']);

        return back()->with('success', "{$product->name} was restocked by {$validated['quantity']} units.");
    }
}
