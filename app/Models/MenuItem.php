<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    // Fields that can be assigned when creating or updating an item.
    protected $fillable = [
        'menu_category_id',
        'name',
        'slug',
        'description',
        'price',
        'is_available',
        'is_taxable',
        'sort_order',
        'image_path',
        'restaurant_id'
    ];

    // Automatically convert database values into PHP types.
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_taxable' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    // Each menu item belongs to one category.
    public function category(): BelongsTo
    {
        return $this->belongsTo(
            MenuCategory::class,
            'menu_category_id'
        );
    }

    // Retrieve only available menu items.
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    // Retrieve menu items in display order.
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')
                     ->orderBy('name');
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
