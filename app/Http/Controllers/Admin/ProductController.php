<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('categoryRef')->latest();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'integer|min:0',
            'image' => 'nullable|image|max:51200',
            'image_1' => 'nullable|image|max:51200',
            'image_2' => 'nullable|image|max:51200',
            'image_3' => 'nullable|image|max:51200',
        ]);

        $slug = \Illuminate\Support\Str::slug($validated['name']);
        
        // Basic slug uniqueness check
        if (Product::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . time();
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $image1Path = null;
        if ($request->hasFile('image_1')) {
            $image1Path = $request->file('image_1')->store('products', 'public');
        }

        $image2Path = null;
        if ($request->hasFile('image_2')) {
            $image2Path = $request->file('image_2')->store('products', 'public');
        }

        $image3Path = null;
        if ($request->hasFile('image_3')) {
            $image3Path = $request->file('image_3')->store('products', 'public');
        }

        Product::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'category_id' => $validated['category_id'],
            'stock' => $validated['stock'] ?? 0,
            'image_path' => $imagePath,
            'image_1_path' => $image1Path,
            'image_2_path' => $image2Path,
            'image_3_path' => $image3Path,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'integer|min:0',
            'image' => 'nullable|image|max:51200',
            'image_1' => 'nullable|image|max:51200',
            'image_2' => 'nullable|image|max:51200',
            'image_3' => 'nullable|image|max:51200',
        ]);

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('products', 'public');
        }

        if ($request->hasFile('image_1')) {
            $validated['image_1_path'] = $request->file('image_1')->store('products', 'public');
        }

        if ($request->hasFile('image_2')) {
            $validated['image_2_path'] = $request->file('image_2')->store('products', 'public');
        }

        if ($request->hasFile('image_3')) {
            $validated['image_3_path'] = $request->file('image_3')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted.');
    }
}
