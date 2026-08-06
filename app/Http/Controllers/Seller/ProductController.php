<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $store = Auth::user()->store;
        $products = Product::where('store_id', $store->id)
            ->with(['category', 'variants'])
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('seller.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $store = Auth::user()->store;

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'image_urls' => 'nullable|string',
            'image_url' => 'nullable|string',
            'variants' => 'nullable|array',
            'variants.*.name' => 'required_with:variants|string',
            'variants.*.sku' => 'required_with:variants|string',
            'variants.*.additional_price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'required_with:variants|integer|min:0',
        ]);

        $imagePaths = [];

        // 1. Process multiple file uploads (unlimited photos allowed)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('products', 'public');
            }
        }

        // 2. Process multiple image URLs (separated by line break or comma)
        if ($request->filled('image_urls')) {
            $urls = preg_split('/\r\n|\r|\n|,/', $request->image_urls);
            foreach ($urls as $url) {
                $trimmed = trim($url);
                if (!empty($trimmed)) {
                    $imagePaths[] = $trimmed;
                }
            }
        }

        // 3. Single image URL fallback
        if ($request->filled('image_url')) {
            $trimmed = trim($request->image_url);
            if (!empty($trimmed) && !in_array($trimmed, $imagePaths)) {
                $imagePaths[] = $trimmed;
            }
        }

        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'base_price' => $request->base_price,
            'stock' => $request->stock,
            'sku' => $request->sku,
            'images' => $imagePaths,
            'is_active' => true,
        ]);

        // Create variants if supplied
        if ($request->has('variants')) {
            foreach ($request->variants as $variantData) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'name' => $variantData['name'],
                    'sku' => $variantData['sku'],
                    'additional_price' => $variantData['additional_price'] ?? 0.00,
                    'stock' => $variantData['stock'],
                ]);
            }
        }

        return redirect()->route('seller.products.index')->with('success', 'Product created successfully with ' . count($imagePaths) . ' image(s).');
    }

    public function edit(Product $product)
    {
        if ($product->store_id !== Auth::user()->store->id) {
            abort(403);
        }

        $categories = Category::all();
        $product->load('variants');

        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->store_id !== Auth::user()->store->id) {
            abort(403);
        }

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'image_urls' => 'nullable|string',
            'image_url' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $imagePaths = $product->images ?? [];

        // Add new file uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('products', 'public');
            }
        }

        // Add new image URLs
        if ($request->filled('image_urls')) {
            $urls = preg_split('/\r\n|\r|\n|,/', $request->image_urls);
            foreach ($urls as $url) {
                $trimmed = trim($url);
                if (!empty($trimmed) && !in_array($trimmed, $imagePaths)) {
                    $imagePaths[] = $trimmed;
                }
            }
        }

        if ($request->filled('image_url')) {
            $trimmed = trim($request->image_url);
            if (!empty($trimmed) && !in_array($trimmed, $imagePaths)) {
                $imagePaths[] = $trimmed;
            }
        }

        $product->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'base_price' => $request->base_price,
            'stock' => $request->stock,
            'sku' => $request->sku,
            'images' => $imagePaths,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('seller.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->store_id !== Auth::user()->store->id) {
            abort(403);
        }

        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }
}