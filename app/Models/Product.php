<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'unit_price',
        'stock_quantity',
        'reorder_level',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStockStateAttribute(): string
    {
        if ($this->stock_quantity <= 0) {
            return 'out';
        }

        if ($this->stock_quantity <= $this->reorder_level) {
            return 'low';
        }

        return 'healthy';
    }

    public function getCatalogCategoryAttribute(): string
    {
        $name = strtolower($this->name.' '.$this->description);

        return match (true) {
            str_contains($name, 'scanner') || str_contains($name, 'terminal') || str_contains($name, 'tablet') => 'Retail Tech',
            str_contains($name, 'printer') || str_contains($name, 'label') || str_contains($name, 'tape') => 'Labeling',
            str_contains($name, 'cart') || str_contains($name, 'shelf') || str_contains($name, 'bin') || str_contains($name, 'rack') => 'Warehouse',
            str_contains($name, 'scale') || str_contains($name, 'mailer') || str_contains($name, 'box') || str_contains($name, 'packing') => 'Shipping',
            str_contains($name, 'camera') || str_contains($name, 'lock') || str_contains($name, 'badge') => 'Security',
            default => 'Operations',
        };
    }

    public function getCatalogIconAttribute(): string
    {
        return match ($this->catalog_category) {
            'Retail Tech' => 'fa-tablet-screen-button',
            'Labeling' => 'fa-tags',
            'Warehouse' => 'fa-warehouse',
            'Shipping' => 'fa-truck-ramp-box',
            'Security' => 'fa-shield-halved',
            default => 'fa-screwdriver-wrench',
        };
    }

    public function getStockLabelAttribute(): string
    {
        return match ($this->stock_state) {
            'healthy' => 'Ready to sell',
            'low' => 'Low stock',
            default => 'Out of stock',
        };
    }
}
