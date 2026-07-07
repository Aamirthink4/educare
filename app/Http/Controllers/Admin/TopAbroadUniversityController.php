<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopAbroadUniversity;
use Illuminate\Http\Request;

class TopAbroadUniversityController extends Controller
{
    public function index()
    {
        $items = TopAbroadUniversity::latest()->paginate(10);
        return view('admin.top-abroad-universities.index', compact('items'));
    }

    public function create()
    {
        return view('admin.top-abroad-universities.create');
    }

    public function store(Request $request)
    {
        TopAbroadUniversity::create($request->all());
        return redirect()->route('admin.top-abroad-universities.index');
    }

    public function edit(TopAbroadUniversity $top_abroad_university)
    {
        return view('admin.top-abroad-universities.edit', compact('top_abroad_university'));
    }

    public function update(Request $request, TopAbroadUniversity $top_abroad_university)
    {
        $top_abroad_university->update($request->all());
        return redirect()->route('admin.top-abroad-universities.index');
    }

    public function destroy(TopAbroadUniversity $top_abroad_university)
    {
        $top_abroad_university->delete();
        return back();
    }
}