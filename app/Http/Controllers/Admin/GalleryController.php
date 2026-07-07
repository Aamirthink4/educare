<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        $menuItems = MenuItem::where('status', 1)->get();

        return view('admin.galleries.create', compact('menuItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:0,1',

        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $path = $img->store('gallery', 'public');

                Gallery::create([
                    'menu_item_id' => $request->menu_item_id,
                    'title' => $request->title,
                    'images' => $path,
                    'status' => $request->status
                ]);
            }
        }

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Image added to gallery');
    }

    public function edit($id)
    {
        $gallery = Gallery::findOrFail($id);
        $menuItems = MenuItem::where('status', 1)->get();

        return view('admin.galleries.edit', compact('gallery', 'menuItems'));
    }


    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'nullable|string|max:255',
            'menu_item_id' => 'required',
            // 'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        // Update image if uploaded
        if ($request->hasFile('images')) {

            // delete old image
            if ($gallery->images && Storage::disk('public')->exists($gallery->images)) {
                Storage::disk('public')->delete($gallery->images);
            }

            $path = $request->file('images')->store('gallery', 'public');
            $gallery->images = $path;
        }

        $gallery->update([
            'title' => $request->title,
            'menu_item_id' => $request->menu_item_id,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery image updated successfully');
    }


    public function destroy(Gallery $gallery)
    {
        Storage::disk('public')->delete($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Gallery Image deleted successfully');
    }
}
