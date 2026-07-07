<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriDocument;
use Illuminate\Http\Request;

class NriDocumentController extends Controller
{
    public function index()
    {
        $items = NriDocument::latest()->paginate(10);
        return view('admin.nri-documents.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-documents.create');
    }

    public function store(Request $request)
    {
        NriDocument::create($request->all());
        return redirect()->route('admin.nri-documents.index');
    }

    public function edit(NriDocument $nri_document)
    {
        return view('admin.nri-documents.edit', compact('nri_document'));
    }

    public function update(Request $request, NriDocument $nri_document)
    {
        $nri_document->update($request->all());
        return redirect()->route('admin.nri-documents.index');
    }

    public function destroy(NriDocument $nri_document)
    {
        $nri_document->delete();
        return back();
    }
}