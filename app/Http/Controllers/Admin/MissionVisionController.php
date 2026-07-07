<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MissionVision;

class MissionVisionController extends Controller
{
    public function index()
    {
        $items = MissionVision::latest()->paginate(10);
        return view('admin.mission-vision.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mission-vision.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:mission,vision',
            'title' => 'required',
            'description' => 'required',
            'status' => 'required'
        ]);

        MissionVision::create($data);

        return redirect()->route('admin.mission-vision.index');
    }

    public function edit(MissionVision $mission_vision)
    {
        return view('admin.mission-vision.edit', compact('mission_vision'));
    }

    public function update(Request $request, MissionVision $mission_vision)
    {
        $data = $request->validate([
            'type' => 'required|in:mission,vision',
            'title' => 'required',
            'description' => 'required',
            'status' => 'required'
        ]);

        $mission_vision->update($data);

        return redirect()->route('admin.mission-vision.index');
    }

    public function destroy(MissionVision $mission_vision)
    {
        $mission_vision->delete();
        return back();
    }
}