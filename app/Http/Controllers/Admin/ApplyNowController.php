<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplyNow;
use App\Exports\ApplyNowExport;
use Maatwebsite\Excel\Facades\Excel;

class ApplyNowController extends Controller
{
    public function index()
    {
        $applications = ApplyNow::latest()->paginate(10);
        return view('admin.apply_now.index', compact('applications'));
    }

    public function show($id)
    {
        $application = ApplyNow::findOrFail($id);
        return view('admin.apply_now.show', compact('application'));
    }

    public function destroy($id)
    {
        $application = ApplyNow::findOrFail($id);
        $application->delete();

        return redirect()->route('admin.apply-now.index')
            ->with('success', 'Application deleted successfully');
    }
    public function export()
    {
        return Excel::download(new ApplyNowExport, 'apply_now_applications.xlsx');
    }
}