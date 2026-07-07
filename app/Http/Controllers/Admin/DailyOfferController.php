<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DailyOffer;
use App\Models\MenuItem;
use Illuminate\Container\Attributes\Storage;

class DailyOfferController extends Controller
{
    public function index()
    {
        $offers = DailyOffer::with('menuItem')->latest()->paginate(10);
        return view('admin.daily-offers.index', compact('offers'));
    }

    public function create()
    {
        $menuItems = MenuItem::where('status', 1)->get();
        return view('admin.daily-offers.create', compact('menuItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'discount_percent' => 'required|integer|min:1|max:90',
            'offer_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('daily-offers', 'public');
        }

        DailyOffer::create([
            'menu_item_id' => $request->menu_item_id,
            'discount_percent' => $request->discount_percent,
            'offer_date' => $request->offer_date,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.daily-offers.index')
            ->with('success', 'Daily offer added successfully');
    }

    public function edit(DailyOffer $dailyOffer)
    {
        $menuItems = MenuItem::where('status', 1)->get();
        return view('admin.daily-offers.edit', compact('dailyOffer', 'menuItems'));
    }

    public function update(Request $request, DailyOffer $dailyOffer)
    {
        $request->validate([
            'menu_item_id' => 'required',
            'discount_percent' => 'required|integer',
            'offer_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|boolean'
        ]);

        if ($request->hasFile('image')) {
            if ($dailyOffer->image && Storage::disk('public')->exists($dailyOffer->image)) {
                Storage::disk('public')->delete($dailyOffer->image);
            }

            $dailyOffer->image = $request->file('image')->store('daily-offers', 'public');
        }

        $dailyOffer->update([
            'menu_item_id' => $request->menu_item_id,
            'discount_percent' => $request->discount_percent,
            'offer_date' => $request->offer_date,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.daily-offers.index')
            ->with('success', 'Daily offer updated');
    }

    public function destroy(DailyOffer $dailyOffer)
    {
        $dailyOffer->delete();
        return back()->with('success', 'Offer deleted');
    }
}
