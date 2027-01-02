<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Restaurant extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'address',
        'timezone',
        'currency',
        'tax_rate',
        'logo_path',
        'is_active'
    ];

    public function menuCategories()
    {
        return $this->hasMany(MenuCategory::class);
    }
    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
