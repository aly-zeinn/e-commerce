<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partner;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('order')->get();
        return view('dashboard.partners', compact('partners'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['image', '_token']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('partners', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        Partner::create($data);

        return redirect()->route('dashboard.partners')->with('success', 'Partner created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'link' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $partner = Partner::findOrFail($id);
        $data = $request->except(['image', '_token', '_method']);

        // Handle image upload - always replace if new image is uploaded
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($partner->image) {
                if (strpos($partner->image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $partner->image);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($partner->image, 'partners/') !== false) {
                    Storage::disk('public')->delete($partner->image);
                }
            }
            
            // Store new image
            $imagePath = $request->file('image')->store('partners', 'public');
            $data['image'] = '/storage/' . $imagePath;
        }

        // Update all fields
        $partner->update($data);

        return redirect()->route('dashboard.partners')->with('success', 'Partner updated successfully!');
    }

    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);
        
        // Delete associated image file
        if ($partner->image) {
            if (strpos($partner->image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $partner->image);
                Storage::disk('public')->delete($oldPath);
            } elseif (strpos($partner->image, 'partners/') !== false) {
                Storage::disk('public')->delete($partner->image);
            }
        }
        
        $partner->delete();

        return redirect()->route('dashboard.partners')->with('success', 'Partner deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:partners,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            Partner::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
