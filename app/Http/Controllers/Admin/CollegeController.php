<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\StudyAbroadCountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CollegeController extends Controller
{
    public function index()
    {
        $colleges = College::with('country')->latest()->paginate(10);
        return view('admin.colleges.index', compact('colleges'));
    }

    public function create()
    {
        $countries = StudyAbroadCountry::where('status', 1)
            ->orderBy('title', 'asc')   // 👈 alphabetical order
            ->get();
        return view('admin.colleges.create', compact('countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'study_abroad_country_id' => 'required|exists:study_abroad_countries,id',
            'name'        => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'images.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|boolean',
        ]);

        $imagePaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('colleges', 'public');
            }
        }

        $data['images'] = $imagePaths;

        College::create($data);

        return redirect()
            ->route('admin.colleges.index')
            ->with('success', 'College added successfully');
    }

    public function edit(College $college)
    {
        $countries = StudyAbroadCountry::where('status', 1)
            ->orderBy('title', 'asc')   // 👈 alphabetical order
            ->get();
        return view('admin.colleges.edit', compact('college', 'countries'));
    }

    public function update(Request $request, College $college)
    {
        $data = $request->validate([
            'study_abroad_country_id' => 'required|exists:study_abroad_countries,id',
            'name'        => 'required|string|max:255',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'images.*'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|boolean',
        ]);

        $existingImages = $college->images ?? [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $existingImages[] = $image->store('colleges', 'public');
            }
        }

        $data['images'] = $existingImages;

        $college->update($data);

        return redirect()
            ->route('admin.colleges.index')
            ->with('success', 'College updated successfully');
    }

    public function deleteImage(Request $request, College $college)
    {

        $request->validate([
            'image' => 'required|string'
        ]);

        $images = $college->images ?? [];

        if (($key = array_search($request->image, $images)) !== false) {

            // delete file
            if (Storage::disk('public')->exists($request->image)) {
                Storage::disk('public')->delete($request->image);
            }

            // remove from array
            unset($images[$key]);

            // reindex array
            $college->update([
                'images' => array_values($images)
            ]);
        }

        return back()->with('success', 'Image removed successfully');
    }


    public function destroy(College $college)
    {
        if ($college->images) {
            foreach ($college->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }

        $college->delete();

        return redirect()
            ->route('admin.colleges.index')
            ->with('success', 'College deleted successfully');
    }
}
