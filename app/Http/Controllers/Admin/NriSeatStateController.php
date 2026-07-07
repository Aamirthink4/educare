<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NriSeatState;
use Illuminate\Http\Request;

class NriSeatStateController extends Controller
{
    public function index()
    {
        $items = NriSeatState::latest()->paginate(10);
        return view('admin.nri-seat-states.index', compact('items'));
    }

    public function create()
    {
        return view('admin.nri-seat-states.create');
    }

    public function store(Request $request)
    {
        NriSeatState::create($request->all());
        return redirect()->route('admin.nri-seat-states.index');
    }

    public function edit(NriSeatState $nri_seat_state)
    {
        return view('admin.nri-seat-states.edit', compact('nri_seat_state'));
    }

    public function update(Request $request, NriSeatState $nri_seat_state)
    {
        $nri_seat_state->update($request->all());
        return redirect()->route('admin.nri-seat-states.index');
    }

    public function destroy(NriSeatState $nri_seat_state)
    {
        $nri_seat_state->delete();
        return back();
    }
}