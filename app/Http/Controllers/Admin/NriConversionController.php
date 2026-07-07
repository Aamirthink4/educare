<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriConversion;
use Illuminate\Http\Request;

class NriConversionController extends Controller
{
    public function index()
    {
        $items = NriConversion::latest()->paginate(10);
        return view('admin.nri-conversion.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-conversion.create');
    }

    public function store(Request $request)
    {
        NriConversion::create($request->all());
        return redirect()->route('admin.nri-conversion.index');
    }

    public function edit(NriConversion $nri_conversion)
    {
        return view('admin.nri-conversion.edit', compact('nri_conversion'));
    }

    public function update(Request $request, NriConversion $nri_conversion)
    {
        $nri_conversion->update($request->all());
        return redirect()->route('admin.nri-conversion.index');
    }

    public function destroy(NriConversion $nri_conversion)
    {
        $nri_conversion->delete();
        return back();
    }
}