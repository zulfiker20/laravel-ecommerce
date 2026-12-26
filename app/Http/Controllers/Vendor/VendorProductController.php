<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\MultiImg;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class VendorProductController extends Controller
{
    // Product List
    public function index()
    {
        $id = Auth::user()->id;
        $products = Product::where('vendor_id', $id)->latest()->get();
        $products = Product::with([
            'brand',
            'category',
            'subcategory'
        ])->latest()->where('vendor_id', $id)->get();

        return view('vendor.product.index', compact('products'));
    }

    // Create Form
    public function create()
    {
        $brands = Brand::latest()->get();
        $categories = Category::latest()->get();
        $subcategories = Subcategory::latest()->get();

        return view('vendor.product.create', compact(
            'brands',
            'categories',
            'subcategories'
        ));
    }

   // Store Product
public function store(Request $request)
{
    $validated = $request->validate([
        'brand_id'          => 'nullable|exists:brands,id',
        'category_id'       => 'nullable|exists:categories,id',
        'subcategory_id'    => 'nullable|exists:sub_categories,id',
        'product_name'      => 'required|string|max:255',
        'product_code'      => 'nullable|string|max:255',
        'product_qty'       => 'nullable|integer',
        'product_tags'      => 'nullable|string|max:255',
        'product_size'      => 'nullable|string|max:255',
        'product_color'     => 'nullable|string|max:255',
        'selling_price'     => 'required|numeric',
        'discount_price'    => 'nullable|numeric',
        'short_descp'       => 'nullable|string',
        'long_descp'        => 'nullable|string',
        'product_thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        'hot_deals'         => 'nullable',
        'featured'          => 'nullable',
        'special_offer'     => 'nullable',
        'special_deals'     => 'nullable',
    ]);

    if ($request->hasFile('product_thumbnail')) {
        $validated['product_thumbnail'] = $request->file('product_thumbnail')
            ->store('products/thumbnail', 'public');
    }

    $validated['product_slug'] = Str::slug($request->product_name);
    $validated['vendor_id'] = Auth::id();
    $validated['status'] = 'active';

    $product = Product::create($validated);

    if ($request->hasFile('multi_img')) {
        foreach ($request->file('multi_img') as $img) {
            MultiImg::create([
                'product_id' => $product->id,
                'photo_name' => $img->store('products/multi-image', 'public'),
            ]);
        }
    }

    return redirect()
        ->route('vendor.product.index')
        ->with('success', 'Product created successfully.');
}


    // Edit Form
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        $brands = Brand::latest()->get();
        $categories = Category::latest()->get();
        $subcategories = Subcategory::latest()->get();

        return view('vendor.product.edit', compact(
            'product',
            'brands',
            'categories',
            'subcategories'
        ));
    }

   // Update Product
public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $validated = $request->validate([
        'brand_id'          => 'nullable|exists:brands,id',
        'category_id'       => 'nullable|exists:categories,id',
        'subcategory_id'    => 'nullable|exists:sub_categories,id',
        'product_name'      => 'required|string|max:255',
        'product_code'      => 'nullable|string|max:255',
        'product_qty'       => 'nullable|integer',
        'product_tags'      => 'nullable|string|max:255',
        'product_size'      => 'nullable|string|max:255',
        'product_color'     => 'nullable|string|max:255',
        'selling_price'     => 'required|numeric',
        'discount_price'    => 'nullable|numeric',
        'short_descp'       => 'nullable|string',
        'long_descp'        => 'nullable|string',
        'product_thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
     
    ]);
      // Checkbox values: checked = 1, unchecked = 0
    $validated['hot_deals'] = $request->has('hot_deals') ? 1 : 0;
    $validated['featured'] = $request->has('featured') ? 1 : 0;
    $validated['special_offer'] = $request->has('special_offer') ? 1 : 0;
    $validated['special_deals'] = $request->has('special_deals') ? 1 : 0;

    if ($request->hasFile('product_thumbnail')) {
        $validated['product_thumbnail'] = $request->file('product_thumbnail')
            ->store('products/thumbnail', 'public');
    }

    $validated['product_slug'] = Str::slug($request->product_name);

    $product->update($validated);

    // Multiple Image Upload
    if ($request->hasFile('multi_img')) {
        foreach ($request->file('multi_img') as $img) {
            MultiImg::create([
                'product_id' => $product->id,
                'photo_name' => $img->store('products/multi-image', 'public'),
            ]);
        }
    }

    return redirect()
        ->route('vendor.product.index')
        ->with('success', 'Product updated successfully.');
}

    // Delete Product
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->product_thumbnail) {
            Storage::disk('public')->delete(
                $product->product_thumbnail
            );
        }

        $product->delete();

        return redirect()
            ->route('vendor.product.index')
            ->with('success', 'Product deleted successfully.');
    }
}
