<?php
namespace App\Http\Controllers;
use App\Models\MenuItem;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use App\Http\Requests\ItemRequestHandler;
use App\Services\ImageUploadService;
use App\Services\SlugGenerator;
use Inertia\Inertia;

class MenuItemController extends Controller
{
    /**
     * Display the menu items listing.
     */
    public function index(Request $request)
    {
        // Get the search keyword from the request.
        $search = $request->input('search');

        // Retrieve menu items with search and pagination.
        $menuItems = MenuItem::query()
            ->with('category')
            ->when($search, function ($query, $search) {
                $query->where('name', 'ILIKE', "%{$search}%");
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();
        $category= MenuCategory::query()->where('is_active',true)->orderBy('sort_order')->get(['id', 'name']);


        // Send menu items and filters to the Vue page.
        return Inertia::render('Menu/Items/Index', [
            'menuItems' => $menuItems,
            'categories' => $category,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }



    public function store(ItemRequestHandler $request, ImageUploadService $imageUploadService, SlugGenerator $slugGenerator)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image_path'] = $imageUploadService
                ->store($request->file('image'), 'menu-items');
        }
        unset($validated['image']);

        //Generating slug from name
        $slug= $slugGenerator->generate($validated['name'],MenuItem::class);
        $validated['slug'] = $slug;

        MenuItem::create($validated);

        return redirect()->back()->with('success', 'Item created successfully.');
    }

    public function update(ItemRequestHandler $request, MenuItem $item, ImageUploadService $imageUploadService, SlugGenerator $slugGenerator)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            // Delete the old image if it exists
            if ($item->image_path) {
                $imageUploadService->delete($item->image_path);
            }
            $validated['image_path'] = $imageUploadService
                ->store($request->file('image'), 'menu-items');
        }
        unset($validated['image']);

        //Generating slug from name
        $slug= $slugGenerator->generate($validated['name'],MenuItem::class);
        $validated['slug'] = $slug;

        $item->update($validated);

        return redirect()->back()->with('success', 'Item updated successfully.');
    }
}
