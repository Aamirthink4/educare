<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopUniversityAbroad;
use Illuminate\Http\Request;

class TopUniversityAbroadController extends Controller
{
    public function index()
    {
        $items = TopUniversityAbroad::latest()->paginate(10);
        return view('admin.top-universities.index', compact('items'));
    }

    public function create()
    {
        return view('admin.top-universities.create');
    }

    public function store(Request $request)
    {
        TopUniversityAbroad::create($request->all());
        return redirect()->route('admin.top-universities.index');
    }

    public function edit(TopUniversityAbroad $top_university)
    {
        return view('admin.top-universities.edit', compact('top_university'));
    }

    public function update(Request $request, TopUniversityAbroad $top_university)
    {
        $top_university->update($request->all());
        return redirect()->route('admin.top-universities.index');
    }

    public function destroy(TopUniversityAbroad $top_university)
    {
        $top_university->delete();
        return back();
    }
}
