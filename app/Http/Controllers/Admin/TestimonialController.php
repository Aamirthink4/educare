<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Models\StudyAbroadCountry;

// app/Http/Controllers/Admin/TestimonialController.php
class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        $countries = StudyAbroadCountry::where('status', 1)->get();
        return view('admin.testimonials.create',compact('countries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'study_abroad_country_id' => 'required|exists:study_abroad_countries,id',
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->image->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index');
    }
    public function edit(Testimonial $testimonial)
    {
        $countries = StudyAbroadCountry::where('status', 1)->get();
        return view('admin.testimonials.edit', compact('testimonial','countries'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'study_abroad_country_id' => 'required|exists:study_abroad_countries,id',
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required|min:1|max:5',
            'status' => 'required'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->image->store('testimonials', 'public');
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return back();
    }
}
