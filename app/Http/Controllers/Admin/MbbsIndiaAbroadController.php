<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MbbsIndiaAbroad;
use Illuminate\Http\Request;

class MbbsIndiaAbroadController extends Controller
{
    public function index()
    {
        $items = MbbsIndiaAbroad::latest()->paginate(10);
        return view('admin.mbbs-india-abroad.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mbbs-india-abroad.create');
    }

    public function store(Request $request)
    {
        MbbsIndiaAbroad::create($request->all());
        return redirect()->route('admin.mbbs-india-abroad.index');
    }

    public function edit(MbbsIndiaAbroad $mbbs_india_abroad)
    {
        return view('admin.mbbs-india-abroad.edit', compact('mbbs_india_abroad'));
    }

    public function update(Request $request, MbbsIndiaAbroad $mbbs_india_abroad)
    {
        $mbbs_india_abroad->update($request->all());
        return redirect()->route('admin.mbbs-india-abroad.index');
    }

    public function destroy(MbbsIndiaAbroad $mbbs_india_abroad)
    {
        $mbbs_india_abroad->delete();
        return back();
    }
}