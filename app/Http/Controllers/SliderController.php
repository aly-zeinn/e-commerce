<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('order')->get();
        return view('dashboard.sliders', compact('sliders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'nullable|string|max:255',
            'title' => 'required|string|max:1000',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'inner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->except(['background_image', 'inner_image', '_token']);

        // Handle background image upload
        if ($request->hasFile('background_image')) {
            $backgroundPath = $request->file('background_image')->store('sliders', 'public');
            $data['background_image'] = '/storage/' . $backgroundPath;
        }

        // Handle inner image upload
        if ($request->hasFile('inner_image')) {
            $innerPath = $request->file('inner_image')->store('sliders', 'public');
            $data['inner_image'] = '/storage/' . $innerPath;
        }

        Slider::create($data);

        return redirect()->route('dashboard.sliders')->with('success', 'Slider created successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'nullable|string|max:255',
            'title' => 'required|string|max:1000',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'inner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $slider = Slider::findOrFail($id);
        $data = $request->except(['background_image', 'inner_image', '_token', '_method']);

        // Handle background image upload - always replace if new image is uploaded
        if ($request->hasFile('background_image')) {
            // Delete old image if exists
            if ($slider->background_image) {
                // Handle both /storage/ and direct storage paths
                if (strpos($slider->background_image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $slider->background_image);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($slider->background_image, 'sliders/') !== false) {
                    Storage::disk('public')->delete($slider->background_image);
                }
            }
            
            // Store new image
            $backgroundPath = $request->file('background_image')->store('sliders', 'public');
            $data['background_image'] = '/storage/' . $backgroundPath;
        }

        // Handle inner image upload - always replace if new image is uploaded
        if ($request->hasFile('inner_image')) {
            // Delete old image if exists
            if ($slider->inner_image) {
                // Handle both /storage/ and direct storage paths
                if (strpos($slider->inner_image, '/storage/') === 0) {
                    $oldPath = str_replace('/storage/', '', $slider->inner_image);
                    Storage::disk('public')->delete($oldPath);
                } elseif (strpos($slider->inner_image, 'sliders/') !== false) {
                    Storage::disk('public')->delete($slider->inner_image);
                }
            }
            
            // Store new image
            $innerPath = $request->file('inner_image')->store('sliders', 'public');
            $data['inner_image'] = '/storage/' . $innerPath;
        }

        // Update all fields
        $slider->update($data);

        return redirect()->route('dashboard.sliders')->with('success', 'Slider updated successfully!');
    }

    public function destroy($id)
    {
        $slider = Slider::findOrFail($id);
        
        // Delete associated image files
        if ($slider->background_image) {
            if (strpos($slider->background_image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $slider->background_image);
                Storage::disk('public')->delete($oldPath);
            } elseif (strpos($slider->background_image, 'sliders/') !== false) {
                Storage::disk('public')->delete($slider->background_image);
            }
        }
        
        if ($slider->inner_image) {
            if (strpos($slider->inner_image, '/storage/') === 0) {
                $oldPath = str_replace('/storage/', '', $slider->inner_image);
                Storage::disk('public')->delete($oldPath);
            } elseif (strpos($slider->inner_image, 'sliders/') !== false) {
                Storage::disk('public')->delete($slider->inner_image);
            }
        }
        
        $slider->delete();

        return redirect()->route('dashboard.sliders')->with('success', 'Slider deleted successfully!');
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:sliders,id',
            'order.*.order' => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            Slider::where('id', $item['id'])->update(['order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}
