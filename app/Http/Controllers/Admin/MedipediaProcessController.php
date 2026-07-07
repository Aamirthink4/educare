<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MedipediaProcess;
use Illuminate\Http\Request;

class MedipediaProcessController extends Controller
{
    public function index()
    {
        $items = MedipediaProcess::latest()->paginate(10);
        return view('admin.medipedia-process.index', compact('items'));
    }

    public function create()
    {
        return view('admin.medipedia-process.create');
    }

    public function store(Request $request)
    {
        MedipediaProcess::create($request->all());
        return redirect()->route('admin.medipedia-process.index');
    }

    public function edit(MedipediaProcess $medipedia_process)
    {
        return view('admin.medipedia-process.edit', compact('medipedia_process'));
    }

    public function update(Request $request, MedipediaProcess $medipedia_process)
    {
        $medipedia_process->update($request->all());
        return redirect()->route('admin.medipedia-process.index');
    }

    public function destroy(MedipediaProcess $medipedia_process)
    {
        $medipedia_process->delete();
        return back();
    }
}