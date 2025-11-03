<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Banner;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true);
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('sku', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        // Filter by category if provided
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }
        
        // Get products - prevent duplicates using groupBy and unique
        $products = $query->with('category')
            ->groupBy('products.id')
            ->orderBy('products.order')
            ->orderBy('products.id')
            ->get()
            ->unique('id')
            ->values();
            
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $selectedCategory = $request->category ?? null;
        
        // Get banner for shop page
        $shopBanner = Banner::where('is_active', true)
            ->where('position', 'shop')
            ->orderBy('order')
            ->first();
        
        return view('shop', compact('products', 'categories', 'selectedCategory', 'shopBanner'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'images'])->where('is_active', true)->findOrFail($id);
        
        return view('single', compact('product'));
    }
}