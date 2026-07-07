<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriAdmissionStep;
use Illuminate\Http\Request;

class NriAdmissionStepController extends Controller
{
    public function index()
    {
        $items = NriAdmissionStep::latest()->paginate(10);
        return view('admin.nri-admission-steps.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-admission-steps.create');
    }

    public function store(Request $request)
    {
        NriAdmissionStep::create($request->all());
        return redirect()->route('admin.nri-admission-steps.index');
    }

    public function edit(NriAdmissionStep $nri_admission_step)
    {
        return view('admin.nri-admission-steps.edit', compact('nri_admission_step'));
    }

    public function update(Request $request, NriAdmissionStep $nri_admission_step)
    {
        $nri_admission_step->update($request->all());
        return redirect()->route('admin.nri-admission-steps.index');
    }

    public function destroy(NriAdmissionStep $nri_admission_step)
    {
        $nri_admission_step->delete();
        return back();
    }
}