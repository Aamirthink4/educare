<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MbbsFeeComparison;
use Illuminate\Http\Request;


class MbbsFeeComparisonController extends Controller
{
    public function index()
    {
        $items = MbbsFeeComparison::latest()->paginate(10);
        return view('admin.mbbs-comparison.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mbbs-comparison.create');
    }

    public function store(Request $request)
    {
        MbbsFeeComparison::create($request->all());
        return redirect()->route('admin.mbbs-comparison.index');
    }

    public function edit(MbbsFeeComparison $mbbs_comparison)
    {
        return view('admin.mbbs-comparison.edit', compact('mbbs_comparison'));
    }

    public function update(Request $request, MbbsFeeComparison $mbbs_comparison)
    {
        $mbbs_comparison->update($request->all());
        return redirect()->route('admin.mbbs-comparison.index');
    }

    public function destroy(MbbsFeeComparison $mbbs_comparison)
    {
        $mbbs_comparison->delete();
        return back();
    }
}
