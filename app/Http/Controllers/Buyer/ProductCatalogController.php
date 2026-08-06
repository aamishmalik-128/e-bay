<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductCatalogController extends Controller
{
    public function home()
    {
        $categories = Category::all();
        $featuredProducts = Product::where('is_active', true)->with(['store', 'category'])->latest()->take(8)->get();
        return view('welcome', compact('categories', 'featuredProducts'));
    }

    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with(['store', 'category']);

        // Search query (matches product name, description, or category name)
        if ($request->has('search') && !empty($request->search)) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function ($catQ) use ($search) {
                      $catQ->where('name', 'like', '%' . $search . '%')
                           ->orWhere('slug', 'like', '%' . $search . '%');
                  });
            });
        }

        // Filter by category (matches exact slug, partial slug, or category name)
        if ($request->has('category') && !empty($request->category)) {
            $cat = trim($request->category);
            $query->whereHas('category', function ($q) use ($cat) {
                $q->where('slug', $cat)
                  ->orWhere('slug', 'like', $cat . '-%')
                  ->orWhere('name', 'like', '%' . $cat . '%');
            });
        }

        // Filter by Price Range
        if ($request->has('min_price') && is_numeric($request->min_price)) {
            $query->where('base_price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && is_numeric($request->max_price)) {
            $query->where('base_price', '<=', $request->max_price);
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('buyer.products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['store.seller', 'category', 'variants', 'reviews.user'])
            ->firstOrFail();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('buyer.products.show', compact('product', 'relatedProducts'));
    }
}
