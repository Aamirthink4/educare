<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyAbroadCountry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudyAbroadCountryController extends Controller
{
    public function index()
    {
        $countries = StudyAbroadCountry::latest()->paginate(10);
        return view('admin.study-abroad-countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.study-abroad-countries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image1'      => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'flag'        => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:1024',
            'status'      => 'required|boolean',
        ]);

        $data['image1'] = $request->file('image1')->store('study-abroad-countries', 'public');

        if ($request->hasFile('image2')) {
            $data['image2'] = $request->file('image2')->store('study-abroad-countries', 'public');
        }

        if ($request->hasFile('flag')) {
            $data['flag'] = $request->file('flag')->store('study-abroad-flags', 'public');
        }

        StudyAbroadCountry::create($data);

        return redirect()
            ->route('admin.study-abroad-countries.index')
            ->with('success', 'Country added successfully');
    }

    public function edit(StudyAbroadCountry $study_abroad_country)
    {
        return view(
            'admin.study-abroad-countries.edit',
            compact('study_abroad_country')
        );
    }

    public function update(Request $request, StudyAbroadCountry $study_abroad_country)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image1'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image2'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'flag'        => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:1024',
            'status'      => 'required|boolean',
        ]);

        if ($request->hasFile('image1')) {
            if ($study_abroad_country->image1 && Storage::disk('public')->exists($study_abroad_country->image1)) {
                Storage::disk('public')->delete($study_abroad_country->image1);
            }
            $data['image1'] = $request->file('image1')->store('study-abroad-countries', 'public');
        }

        if ($request->hasFile('image2')) {
            if ($study_abroad_country->image2 && Storage::disk('public')->exists($study_abroad_country->image2)) {
                Storage::disk('public')->delete($study_abroad_country->image2);
            }
            $data['image2'] = $request->file('image2')->store('study-abroad-countries', 'public');
        }

        if ($request->hasFile('flag')) {

        if ($study_abroad_country->flag &&
                Storage::disk('public')->exists($study_abroad_country->flag)) {

                Storage::disk('public')->delete($study_abroad_country->flag);
            }

            $data['flag'] = $request->file('flag')->store('study-abroad-flags', 'public');
        }

        $study_abroad_country->update($data);

        return redirect()
            ->route('admin.study-abroad-countries.index')
            ->with('success', 'Country updated successfully');
    }

    public function destroy(StudyAbroadCountry $study_abroad_country)
    {
        if ($study_abroad_country->image1 && Storage::disk('public')->exists($study_abroad_country->image1)) {
            Storage::disk('public')->delete($study_abroad_country->image1);
        }

        if ($study_abroad_country->image2 && Storage::disk('public')->exists($study_abroad_country->image2)) {
            Storage::disk('public')->delete($study_abroad_country->image2);
        }

        $study_abroad_country->delete();

        return redirect()
            ->route('admin.study-abroad-countries.index')
            ->with('success', 'Country deleted successfully');
    }
}
