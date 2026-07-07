<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MbbsFeeAbroad;
use Illuminate\Http\Request;

class MbbsFeeAbroadController extends Controller
{
    public function index()
    {
        $items = MbbsFeeAbroad::latest()->paginate(10);
        return view('admin.mbbs-fee-abroad.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mbbs-fee-abroad.create');
    }

    public function store(Request $request)
    {
        MbbsFeeAbroad::create($request->all());
        return redirect()->route('admin.mbbs-fee-abroad.index');
    }

    public function edit(MbbsFeeAbroad $mbbs_fee_abroad)
    {
        return view('admin.mbbs-fee-abroad.edit', compact('mbbs_fee_abroad'));
    }

    public function update(Request $request, MbbsFeeAbroad $mbbs_fee_abroad)
    {
        $mbbs_fee_abroad->update($request->all());
        return redirect()->route('admin.mbbs-fee-abroad.index');
    }

    public function destroy(MbbsFeeAbroad $mbbs_fee_abroad)
    {
        $mbbs_fee_abroad->delete();
        return back();
    }
}