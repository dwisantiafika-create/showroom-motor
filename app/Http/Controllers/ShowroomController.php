<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use Illuminate\Http\Request;

class ShowroomController extends Controller
{
    public function home()
    {
        $featured = Motorcycle::where('is_featured', true)->take(4)->get();
        $newArrivals = Motorcycle::orderBy('created_at', 'desc')->take(3)->get();
        
        // Dynamic Brands count
        $brands = Motorcycle::select('brand')
            ->selectRaw('count(*) as count')
            ->groupBy('brand')
            ->get();

        return view('home', compact('featured', 'newArrivals', 'brands'));
    }

    public function catalog(Request $request)
    {
        $query = Motorcycle::query();

        // Filter by Search Keyword (Model or Brand)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('model', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filter by Brand
        if ($request->filled('brand')) {
            $query->where('brand', $request->input('brand'));
        }

        // Filter by Category
        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        // Filter by Min Price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }

        // Filter by Max Price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'cc_desc':
                $query->orderBy('engine_cc', 'desc');
                break;
            case 'latest':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        $motorcycles = $query->paginate(9)->withQueryString();

        // Get filter options
        $brands = Motorcycle::select('brand')->distinct()->pluck('brand');
        $categories = Motorcycle::select('category')->distinct()->pluck('category');

        return view('catalog', compact('motorcycles', 'brands', 'categories'));
    }

    public function detail($id)
    {
        $motorcycle = Motorcycle::findOrFail($id);
        
        // Fetch 3 related motorcycles of the same brand or category (excluding current)
        $related = Motorcycle::where('id', '!=', $motorcycle->id)
            ->where(function($q) use ($motorcycle) {
                $q->where('brand', $motorcycle->brand)
                  ->orWhere('category', $motorcycle->category);
            })
            ->take(3)
            ->get();

        return view('detail', compact('motorcycle', 'related'));
    }
}
