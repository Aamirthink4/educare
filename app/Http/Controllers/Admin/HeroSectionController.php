<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSection;
use Illuminate\Support\Facades\Storage;


class HeroSectionController extends Controller
{
    public function index()
    {
        $details = HeroSection::latest()->paginate(10);
        return view('admin.heroSection.index', compact('details'));
    }

    public function create()
    {
        return view('admin.heroSection.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'badge_text' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);


        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('heroSection', 'public');
        }

        HeroSection::create($data);

        return redirect()->route('admin.hero-section.index')
            ->with('success', 'Hero section added successfully');
    }

    public function edit(HeroSection $hero_section)
    {
        return view('admin.heroSection.edit', compact('hero_section'));
    }


    public function update(Request $request, HeroSection $hero_section)
    {
        $data = $request->validate([
            'badge_text'  => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {

            // delete old image
            if ($hero_section->image && Storage::disk('public')->exists($hero_section->image)) {
                Storage::disk('public')->delete($hero_section->image);
            }

            // upload new image
            $data['image'] = $request->file('image')->store('hero-section', 'public');
        }

        $hero_section->update($data);   

        return redirect()
            ->route('admin.hero-section.index')
            ->with('success', 'Hero section updated successfully');
    }


    public function destroy(HeroSection $hero_section)
    {
        if ($hero_section->image && Storage::disk('public')->exists($hero_section->image)) {
            Storage::disk('public')->delete($hero_section->image);
        }

        $hero_section->delete();

        return redirect()->route('admin.hero-section.index')
            ->with('success', 'Hero section deleted');
    }
}
