<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Get all products with images - prevent duplicates using groupBy and unique
        $products = Product::with('images')
            ->groupBy('products.id')
            ->orderBy('products.order')
            ->orderBy('products.id')
            ->get()
            ->unique('id')
            ->values();
        
        $categories = Category::orderBy('order')->get();
        return view('dashboard.products', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'description_ar' => 'nullable|string|max:2000',
            'price' => 'nullable|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'pdf' => 'nullable|mimes:pdf|max:51200',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'stock' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['image', 'images', 'pdf', '_token']);

        // Handle PDF upload
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('products', 'public');
            $data['pdf'] = '/storage/' . $pdfPath;
        }

        // Set price to null if not provided (since we removed price from UI)
        if (!isset($data['price']) || $data['price'] === '') {
            $data['price'] = null;
        }
        if (!isset($data['old_price']) || $data['old_price'] === '') {
            $data['old_price'] = null;
        }

        // Handle main image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        $product = Product::create($data);

        // Handle additional images upload
        if ($request->hasFile('images')) {
            $order = 0;
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => '/storage/' . $imagePath,
                    'order' => $order++,
                ]);
            }
        }

        return redirect()->route('dashboard.products')->with('success', 'Product created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'name_ar' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'description_ar' => 'nullable|string|max:2000',
            'price' => 'nullable|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'sku' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'pdf' => 'nullable|mimes:pdf|max:51200',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'stock' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->except(['image', 'images', 'pdf', '_token', '_method']);

        // Handle PDF upload
        if ($request->hasFile('pdf')) {
            // Delete old PDF if exists
            if ($product->pdf) {
                if (strpos($product->pdf, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $product->pdf);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($product->pdf, 'products/') !== false) {
                    Storage::disk('public')->delete($product->pdf);
                }
            }
            
            // Store new PDF
            $pdfPath = $request->file('pdf')->store('products', 'public');
            $data['pdf'] = '/storage/' . $pdfPath;
        }

        // Set price to null if not provided (since we removed price from UI)
        if (!isset($data['price']) || $data['price'] === '') {
            $data['price'] = null;
        }
        if (!isset($data['old_price']) || $data['old_price'] === '') {
            $data['old_price'] = null;
        }

        // Handle main image upload - always replace if new image is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                // Handle both /storage/ and direct storage paths
                if (strpos($product->image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $product->image);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($product->image, 'products/') !== false) {
                    Storage::disk('public')->delete($product->image);
                }
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        // Update all fields
        $product->update($data);

        // Handle additional images upload
        if ($request->hasFile('images')) {
            $existingImages = $product->images()->count();
            $order = $existingImages;
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => '/storage/' . $imagePath,
                    'order' => $order++,
                ]);
            }
        }

        return redirect()->route('dashboard.products')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete main product image file
        if ($product->image) {
            if (strpos($product->image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            } elseif (strpos($product->image, 'products/') !== false) {
                Storage::disk('public')->delete($product->image);
            }
        }

        // Delete all additional product images
        foreach ($product->images as $image) {
            if ($image->image) {
                if (strpos($image->image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $image->image);
                    Storage::disk('public')->delete($oldPath);
                }
            }
            $image->delete();
        }
        
        $product->delete();

        return redirect()->route('dashboard.products')->with('success', 'Product deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:products,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            Product::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }

    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        
        // Delete image file
        if ($image->image) {
            if (strpos($image->image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $image->image);
                Storage::disk('public')->delete($oldPath);
            }
        }
        
        $image->delete();

        return response()->json(['success' => true]);
    }

    public function updateImageOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:product_images,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            ProductImage::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}