<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductCatalogController extends Controller
{
    public function home(){
        $categories=Category::whereNull('parent_id')->take(6)->get();
        $featuredProducts=Product::where('is_active',true)->with(['store','category'])->latest()->take(8)->get();
        return view('welcome', compact('categories', 'featuredProducts'));
    }

    public function index(Request $request){
        $query=Product::where('is_active',true)->with(['store','category']);

        //search
        if($request->has('search') && !empty($request->search)){
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        //filter by category
        if ($request->has('category') && !empty($request->category)) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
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
