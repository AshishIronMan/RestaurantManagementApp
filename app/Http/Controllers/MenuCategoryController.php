<?php

namespace App\Http\Controllers;
use App\Models\MenuCategory;
use Inertia\Inertia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class MenuCategoryController extends Controller
{

public function index(Request $request)
{
    $search = $request->input('search');

    $category = MenuCategory::query()
        ->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->ordered()
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('Menu/Categories/Index', [
        'categories' => $category,
        'filters' => [
            'search' => $search,
        ],
    ]);
}

     public function store(Request $request)
     {
        $category= $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                    'required',
                    'string',
                    Rule::unique('menu_categories', 'slug')->whereNull('deleted_at'),
                ],
      'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]);
        MenuCategory::create($category);
        return redirect()->back()->with('success', 'Category created successfully.');

     }

     public function update(Request $request,MenuCategory $category)
     {
        $updateCategory=$request->validate([
            'name'=>['required','string','max:100'],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('menu_categories', 'slug')
                            ->ignore($category->id)
                            ->whereNull('deleted_at'), // <--- Added this
                            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ]
        );
        $category->update($updateCategory);
        return redirect()->back()->with('success','Category updated successfully');
     }

    public function destroy(MenuCategory $category)
    {
        if ($category->items()->exists()) {
            return redirect()->back()
                ->with('error', 'Category has menu items. Move or delete them first.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
}
