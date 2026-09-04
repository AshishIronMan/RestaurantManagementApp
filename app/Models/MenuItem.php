<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFctory, SoftDeletes;
    protected $fillable =[
    
        'name',
        'slug',
        'description',
        'price',
        'is_active',
        'sort_order',
    ];


    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_taxable' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category()
    {
        return $this->belongsTo(MenuCategory::class,'menu_catefory_id');
    }
    

        /**
     * Scope to retrieve available menu items.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    /**
     * Scope menu items in display order.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
