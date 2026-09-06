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
     public function store(Request $request)
     {
        $category= $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'unique:menu_categories,slug'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]);
        MenuCategory::create($category);
        return redirect()->back()->with('success', 'Category created successfully.');

     }

     public function update(Request $request,MenuCategory $category)
     {
        $updateCateory=$request->validate([
            'name'=>['required','string','max:100'],
            'slug' => ['required', 'string', 'max:120', 'unique:menu_categories,slug'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]
        );
        $category->update($updateCategory);
        return redirect()->back()->with('success','Category updated successfully');
     }
}
