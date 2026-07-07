<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
    public function index()
    {
        $abouts = AboutUs::latest()->paginate(10);
        return view('admin.about.index', compact('abouts'));
    }

    public function create()
    {
        return view('admin.about.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image1' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->has('status');

        if ($request->hasFile('image1')) {
            $data['image1'] = $request->file('image1')->store('about-us', 'public');
        }

        if ($request->hasFile('image2')) {
            $data['image2'] = $request->file('image2')->store('about-us', 'public');
        }


        AboutUs::create($data);

        return redirect()->route('admin.about-us.index')
            ->with('success', 'About section added successfully');
    }

    public function edit(AboutUs $about_u)
    {
        return view('admin.about.edit', ['about' => $about_u]);
    }

    public function update(Request $request, AboutUs $about_u)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        // $data['status'] = $request->has('status');

        if ($request->hasFile('image1')) {
            if ($about_u->image1 && Storage::disk('public')->exists($about_u->image1)) {
                Storage::disk('public')->delete($about_u->image1);
            }

            $data['image1'] = $request->file('image1')->store('about-us', 'public');
        }

        if ($request->hasFile('image2')) {
            if ($about_u->image2 && Storage::disk('public')->exists($about_u->image2)) {
                Storage::disk('public')->delete($about_u->image2);
            }

            $data['image2'] = $request->file('image2')->store('about-us', 'public');
        }


        $about_u->update($data);

        return redirect()->route('admin.about-us.index')
            ->with('success', 'About section updated successfully');
    }

    public function destroy(AboutUs $about_u)
    {
        if ($about_u->image && Storage::disk('public')->exists($about_u->image)) {
            Storage::disk('public')->delete($about_u->image);
        }

        $about_u->delete();

        return redirect()->route('admin.about-us.index')
            ->with('success', 'About section deleted');
    }
}
