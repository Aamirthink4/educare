<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriService;
use Illuminate\Http\Request;

class NriServiceController extends Controller
{
    public function index()
    {
        $items = NriService::latest()->paginate(10);
        return view('admin.nri-services.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-services.create');
    }

    public function store(Request $request)
    {
        NriService::create($request->all());
        return redirect()->route('admin.nri-services.index');
    }

    public function edit(NriService $nri_service)
    {
        return view('admin.nri-services.edit', compact('nri_service'));
    }

    public function update(Request $request, NriService $nri_service)
    {
        $nri_service->update($request->all());
        return redirect()->route('admin.nri-services.index');
    }

    public function destroy(NriService $nri_service)
    {
        $nri_service->delete();
        return back();
    }
}