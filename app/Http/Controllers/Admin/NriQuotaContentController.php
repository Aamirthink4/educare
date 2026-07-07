<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriQuotaContent;
use Illuminate\Http\Request;

class NriQuotaContentController extends Controller
{
    public function index()
    {
        $items = NriQuotaContent::latest()->paginate(10);
        return view('admin.nri-quota.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-quota.create');
    }

    public function store(Request $request)
    {
        NriQuotaContent::create($request->all());
        return redirect()->route('admin.nri-quota.index');
    }

    public function edit(NriQuotaContent $nri_quota)
    {
        return view('admin.nri-quota.edit', compact('nri_quota'));
    }

    public function update(Request $request, NriQuotaContent $nri_quota)
    {
        $nri_quota->update($request->all());
        return redirect()->route('admin.nri-quota.index');
    }

    public function destroy(NriQuotaContent $nri_quota)
    {
        $nri_quota->delete();
        return back();
    }
}