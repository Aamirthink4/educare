<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Counselling;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class CounsellingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $details = Counselling::latest()->paginate(10);
        return view('admin.counselling.index', compact('details'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.counselling.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'step_number' => 'required|integer|unique:counsellings,step_number',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('counselling', 'public');
        }

        Counselling::create($data);

        return redirect()
            ->route('admin.counselling.index')
            ->with('success', 'Counselling record added successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Counselling $counselling)
    {
        return view('admin.counselling.edit', compact('counselling'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Counselling $counselling)
    {
        $data = $request->validate([
            'step_number' => [
            'required',
            'integer',
            Rule::unique('counsellings', 'step_number')->ignore($counselling->id)
        ],
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean'

        ]);

        if ($request->hasFile('image')) {

            // delete old image
            if ($counselling->image && Storage::disk('public')->exists($counselling->image)) {
                Storage::disk('public')->delete($counselling->image);
            }

            // upload new image
            $data['image'] = $request->file('image')->store('counselling', 'public');
        }

        $counselling->update($data);

        return redirect()
            ->route('admin.counselling.index')
            ->with('success', 'Counselling record updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Counselling $counselling)
    {
        if ($counselling->image && Storage::disk('public')->exists($counselling->image)) {
            Storage::disk('public')->delete($counselling->image);
        }

        $counselling->delete();

        return redirect()
            ->route('admin.counselling.index')
            ->with('success', 'Counselling record deleted successfully');
    }
}
