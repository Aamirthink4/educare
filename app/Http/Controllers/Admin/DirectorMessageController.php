<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DirectorMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DirectorMessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $details = DirectorMessage::latest()->paginate(10);
        return view('admin.directorMessage.index', compact('details'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.directorMessage.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'name'        => 'required|string|max:255',
            'position'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('director-message', 'public');
        }

        DirectorMessage::create($data);

        return redirect()
            ->route('admin.director-message.index')
            ->with('success', 'Director Message added successfully');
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
    public function edit(DirectorMessage $director_message)
    {
        return view('admin.directorMessage.edit', compact('director_message'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DirectorMessage $director_message)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'name'        => 'required|string|max:255',
            'position'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {

            // delete old image
            if ($director_message->image && Storage::disk('public')->exists($director_message->image)) {
                Storage::disk('public')->delete($director_message->image);
            }

            // upload new image
            $data['image'] = $request->file('image')->store('director-message', 'public');
        }

        $director_message->update($data);

        return redirect()
            ->route('admin.director-message.index')
            ->with('success', 'Director Message updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DirectorMessage $director_message)
    {
        if ($director_message->image && Storage::disk('public')->exists($director_message->image)) {
            Storage::disk('public')->delete($director_message->image);
        }

        $director_message->delete();

        return redirect()->route('admin.director-message.index')
            ->with('success', 'Director Message deleted');
    }
}
