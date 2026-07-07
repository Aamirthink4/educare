<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceEnquiry;

class ServiceEnquiryController extends Controller
{
    public function index()
    {
        $enquiries = ServiceEnquiry::with('service')
            ->latest()
            ->paginate(10);

        return view('admin.service-enquiries.index', compact('enquiries'));
    }

    public function show($id)
    {
        $enquiry = ServiceEnquiry::with('service')->findOrFail($id);
        return view('admin.service-enquiries.show', compact('enquiry'));
    }

    public function destroy($id)
    {
        ServiceEnquiry::findOrFail($id)->delete();
        return back()->with('success', 'Service enquiry deleted successfully.');
    }
}
