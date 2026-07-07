<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopUniversityAdmissionDetail;
use Illuminate\Http\Request;

class TopUniversityAdmissionDetailController extends Controller
{
    public function index()
    {
        $items = TopUniversityAdmissionDetail::latest()->paginate(10);
        return view('admin.top-university-admission-details.index', compact('items'));
    }

    public function create()
    {
        return view('admin.top-university-admission-details.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'university_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'institute_type' => 'required|string|max:255',
            'establishment' => 'required|string|max:255',
            'mbbs_seats' => 'required|integer',
            'admission_process' => 'required|string|max:255',
            'tuition_fees' => 'required|string|max:255',
            'expected_neet_score' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        TopUniversityAdmissionDetail::create($request->all());

        return redirect()->route('admin.top-university-admission-details.index')
                         ->with('success', 'University added successfully.');
    }

    public function edit(TopUniversityAdmissionDetail $topUniversityAdmissionDetail)
    {
        return view('admin.top-university-admission-details.edit', compact('topUniversityAdmissionDetail'));
    }

    public function update(Request $request, TopUniversityAdmissionDetail $topUniversityAdmissionDetail)
    {
        $request->validate([
            'university_name' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'institute_type' => 'required|string|max:255',
            'establishment' => 'required|string|max:255',
            'mbbs_seats' => 'required|integer',
            'admission_process' => 'required|string|max:255',
            'tuition_fees' => 'required|string|max:255',
            'expected_neet_score' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        $topUniversityAdmissionDetail->update($request->all());

        return redirect()->route('admin.top-university-admission-details.index')
                         ->with('success', 'University updated successfully.');
    }

    public function destroy(TopUniversityAdmissionDetail $topUniversityAdmissionDetail)
    {
        $topUniversityAdmissionDetail->delete();

        return redirect()->route('admin.top-university-admission-details.index')
                         ->with('success', 'University deleted successfully.');
    }
}