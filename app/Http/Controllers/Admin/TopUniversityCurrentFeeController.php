<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopUniversityCurrentFee;
use Illuminate\Http\Request;


class TopUniversityCurrentFeeController extends Controller
{
    public function index()
    {
        $items = TopUniversityCurrentFee::latest()->paginate(10);
        return view('admin.top-current-fees.index', compact('items'));
    }

    public function create()
    {
        return view('admin.top-current-fees.create');
    }

    public function store(Request $request)
    {
        TopUniversityCurrentFee::create($request->all());
        return redirect()->route('admin.top-current-fees.index');
    }

    public function edit(TopUniversityCurrentFee $top_current_fee)
    {
        return view('admin.top-current-fees.edit', compact('top_current_fee'));
    }

    public function update(Request $request, TopUniversityCurrentFee $top_current_fee)
    {
        $top_current_fee->update($request->all());
        return redirect()->route('admin.top-current-fees.index');
    }

    public function destroy(TopUniversityCurrentFee $top_current_fee)
    {
        $top_current_fee->delete();
        return back();
    }
}
