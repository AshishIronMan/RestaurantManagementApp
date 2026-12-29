<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = [
        'name',
        'address',
        'phone_number',
        'email',
        'website',
        'description',
        'logo_path',
        'banner_path',
        'is_active'
    ];

    public function menuCategories()
    {
        return $this->hasMany(MenuCategory::class);
    }
    public function menuItems()
    {
        return $this->hasMany(menuItem::class);
    }
}
