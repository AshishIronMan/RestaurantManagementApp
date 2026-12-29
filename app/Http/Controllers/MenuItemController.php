<?php
namespace App\Http\Controllers;
use App\Models\MenuItem;
use Illuminate\Http\Request;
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

        // Send menu items and filters to the Vue page.
        return Inertia::render('Menu/Items/Index', [
            'menuItems' => $menuItems,
            'filters' => [
                'search' => $search,
            ],
        ]);
    }
}
