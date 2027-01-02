<?php

namespace App\Services;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function generate(string $name, string $modelClass): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while ($modelClass::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
