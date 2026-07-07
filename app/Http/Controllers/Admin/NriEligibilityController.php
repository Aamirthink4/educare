<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriEligibility;
use Illuminate\Http\Request;

class NriEligibilityController extends Controller
{
    public function index()
    {
        $items = NriEligibility::latest()->paginate(10);
        return view('admin.nri-eligibilities.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-eligibilities.create');
    }

    public function store(Request $request)
    {
        NriEligibility::create($request->all());
        return redirect()->route('admin.nri-eligibilities.index');
    }

    public function edit(NriEligibility $nri_eligibility)
    {
        return view('admin.nri-eligibilities.edit', compact('nri_eligibility'));
    }

    public function update(Request $request, NriEligibility $nri_eligibility)
    {
        $nri_eligibility->update($request->all());
        return redirect()->route('admin.nri-eligibilities.index');
    }

    public function destroy(NriEligibility $nri_eligibility)
    {
        $nri_eligibility->delete();
        return back();
    }
}