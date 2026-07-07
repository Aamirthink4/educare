<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MbbsAdditionalCost;
use Illuminate\Http\Request;

class MbbsAdditionalCostController extends Controller
{
    public function index()
    {
        $items = MbbsAdditionalCost::latest()->paginate(10);
        return view('admin.mbbs-additional-cost.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mbbs-additional-cost.create');
    }

    public function store(Request $request)
    {
        MbbsAdditionalCost::create($request->all());
        return redirect()->route('admin.mbbs-additional-cost.index');
    }

    public function edit(MbbsAdditionalCost $mbbs_additional_cost)
    {
        return view('admin.mbbs-additional-cost.edit', compact('mbbs_additional_cost'));
    }

    public function update(Request $request, MbbsAdditionalCost $mbbs_additional_cost)
    {
        $mbbs_additional_cost->update($request->all());
        return redirect()->route('admin.mbbs-additional-cost.index');
    }

    public function destroy(MbbsAdditionalCost $mbbs_additional_cost)
    {
        $mbbs_additional_cost->delete();
        return back();
    }
}