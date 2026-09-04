<?php

namespace App\Http\Controllers;
use App\Models\MenuCategory;
use Inertia\Inertia;

use Illuminate\Http\Request;

class MenuCategoryController extends Controller
{
    public function index()
    {
        $category= MenuCategory::query()->ordered()->get();
        return Inertia::render('Menu/Categories/Index',['categories'=>$category]);
    }
}
