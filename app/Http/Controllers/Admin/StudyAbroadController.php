<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyAbroad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudyAbroadController extends Controller
{
    public function index()
    {
        $items = StudyAbroad::latest()->paginate(10);
        return view('admin.study-abroad.index', compact('items'));
    }

    public function create()
    {
        return view('admin.study-abroad.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'banner_image' => 'nullable|image',
            'banner_title' => 'nullable|string|max:255',
            'banner_subtitle' => 'nullable|string|max:255',
            'mbbs_admission_title' => 'nullable|string|max:255',
            'mbbs_admission_description' => 'nullable|string',
            'status' => 'required|boolean'
        ]);

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')
                ->store('study-abroad', 'public');
        }

        StudyAbroad::create($data);

        return redirect()->route('admin.study-abroad.index')
            ->with('success', 'Study Abroad Added');
    }

    public function edit(StudyAbroad $study_abroad)
    {
        return view('admin.study-abroad.edit', compact('study_abroad'));
    }

    public function update(Request $request, StudyAbroad $study_abroad)
    {
        $data = $request->validate([
            'banner_image' => 'nullable|image',
            'banner_title' => 'nullable|string|max:255',
            'banner_subtitle' => 'nullable|string|max:255',
            'mbbs_admission_title' => 'nullable|string|max:255',
            'mbbs_admission_description' => 'nullable|string',
            'status' => 'required|boolean'
        ]);

        if ($request->hasFile('banner_image')) {

            if ($study_abroad->banner_image) {
                Storage::disk('public')->delete($study_abroad->banner_image);
            }

            $data['banner_image'] = $request->file('banner_image')
                ->store('study-abroad', 'public');
        }

        $study_abroad->update($data);

        return redirect()->route('admin.study-abroad.index')
            ->with('success', 'Study Abroad Updated');
    }

    public function destroy(StudyAbroad $study_abroad)
    {
        if ($study_abroad->banner_image) {
            Storage::disk('public')->delete($study_abroad->banner_image);
        }

        $study_abroad->delete();

        return back()->with('success', 'Deleted Successfully');
    }
}