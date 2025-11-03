<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('order')->get();
        return view('dashboard.banners', compact('banners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'position' => ['required', 'string', 'max:255', 'unique:banners,position', 'not_in:banner1,banner2,banner3'],
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['image', '_token']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('banners', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        Banner::create($data);

        return redirect()->route('dashboard.banners')->with('success', 'Banner created successfully!');
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        
        $rules = [
            'position' => ['required', 'string', 'max:255', 'unique:banners,position,' . $id],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'title' => 'nullable|string|max:500',
            'category' => 'nullable|string|max:255',
            'link' => 'nullable|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
        
        // Prevent changing position to banner1/2/3 if current banner is not already one of them
        if (!in_array($banner->position, ['banner1', 'banner2', 'banner3'])) {
            $rules['position'][] = 'not_in:banner1,banner2,banner3';
        }
        
        $request->validate($rules);

        $data = $request->except(['image', '_token', '_method']);

        // Handle image upload - always replace if new image is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($banner->image) {
                // Handle both /storage/ and direct storage paths
                if (strpos($banner->image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $banner->image);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($banner->image, 'banners/') !== false) {
                    Storage::disk('public')->delete($banner->image);
                }
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('banners', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        // Update all fields
        $banner->update($data);

        return redirect()->route('dashboard.banners')->with('success', 'Banner updated successfully!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        
        // Delete associated image file
        if ($banner->image) {
            if (strpos($banner->image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $banner->image);
                Storage::disk('public')->delete($oldPath);
            } elseif (strpos($banner->image, 'banners/') !== false) {
                Storage::disk('public')->delete($banner->image);
            }
        }
        
        $banner->delete();

        return redirect()->route('dashboard.banners')->with('success', 'Banner deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:banners,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            Banner::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
