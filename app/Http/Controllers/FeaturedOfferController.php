<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeaturedOffer;
use Illuminate\Support\Facades\Storage;

class FeaturedOfferController extends Controller
{
    public function index()
    {
        $offers = FeaturedOffer::orderBy('order')->get();
        return view('dashboard.featured-offers', compact('offers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'position' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'nullable|string|max:500',
            'old_price' => 'nullable|string|max:255',
            'new_price' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'countdown_date' => 'nullable|string|max:255',
            'features' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['image', '_token', 'features']);
        
        // Process features as JSON
        if ($request->has('features') && !empty($request->features)) {
            $featuresArray = explode("\n", $request->features);
            $featuresArray = array_map('trim', $featuresArray);
            $featuresArray = array_filter($featuresArray); // Remove empty lines
            $data['features'] = json_encode($featuresArray);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('featured-offers', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        FeaturedOffer::create($data);

        return redirect()->route('dashboard.featured-offers')->with('success', 'Product created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'position' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'nullable|string|max:500',
            'old_price' => 'nullable|string|max:255',
            'new_price' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'countdown_date' => 'nullable|string|max:255',
            'features' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $offer = FeaturedOffer::findOrFail($id);
        $data = $request->except(['image', '_token', '_method', 'features']);
        
        // Process features as JSON
        if ($request->has('features') && !empty($request->features)) {
            $featuresArray = explode("\n", $request->features);
            $featuresArray = array_map('trim', $featuresArray);
            $featuresArray = array_filter($featuresArray); // Remove empty lines
            $data['features'] = json_encode($featuresArray);
        } else {
            $data['features'] = null;
        }

        // Handle image upload - always replace if new image is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($offer->image) {
                if (strpos($offer->image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $offer->image);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($offer->image, 'featured-offers/') !== false) {
                    Storage::disk('public')->delete($offer->image);
                }
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('featured-offers', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        // Update all fields
        $offer->update($data);

        return redirect()->route('dashboard.featured-offers')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $offer = FeaturedOffer::findOrFail($id);
        
        // Delete associated image file
        if ($offer->image) {
            if (strpos($offer->image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $offer->image);
                Storage::disk('public')->delete($oldPath);
            } elseif (strpos($offer->image, 'featured-offers/') !== false) {
                Storage::disk('public')->delete($offer->image);
            }
        }
        
        $offer->delete();

        return redirect()->route('dashboard.featured-offers')->with('success', 'Product deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:featured_offers,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            FeaturedOffer::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
