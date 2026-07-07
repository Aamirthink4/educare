<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ServiceMenuController extends Controller
{
    public function index()
    {
        $menus = ServiceMenu::latest()->paginate(10);
        return view('admin.service-menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.service-menu.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'status' => 'nullable|boolean'
        ]);

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('service-menu', 'public');
        }

        ServiceMenu::create($data);

        return redirect()->route('admin.service-menu.index')
            ->with('success', 'Service Menu added');
    }

    public function edit(ServiceMenu $service_menu)
    {
        return view('admin.service-menu.edit', compact('service_menu'));
    }

    public function update(Request $request, ServiceMenu $service_menu)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'icon' => 'nullable|image',
            'status' => 'nullable|boolean'
        ]);

        if ($request->hasFile('icon')) {
            if ($service_menu->icon) {
                Storage::disk('public')->delete($service_menu->icon);
            }
            $data['icon'] = $request->file('icon')->store('service-menu', 'public');
        }

        $service_menu->update($data);

        return redirect()->route('admin.service-menu.index')
            ->with('success', 'Updated successfully');
    }

    public function destroy(ServiceMenu $service_menu)
    {
        if ($service_menu->icon) {
            Storage::disk('public')->delete($service_menu->icon);
        }

        $service_menu->delete();

        return back()->with('success', 'Deleted successfully');
    }
}