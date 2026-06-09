<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('dashboard.services', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_type' => 'required|in:per_hour,per_day,fixed',
            'icon' => 'nullable|string|max:50',
        ]);

        Service::create($request->all());

        return redirect()->route('dashboard.services')->with('success', 'تم إضافة الخدمة بنجاح');
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price_type' => 'required|in:per_hour,per_day,fixed',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $service->update($request->all());

        return redirect()->route('dashboard.services')->with('success', 'تم تحديث الخدمة بنجاح');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('dashboard.services')->with('success', 'تم حذف الخدمة بنجاح');
    }

    public function toggle($id)
    {
        $service = Service::findOrFail($id);
        $service->update(['is_active' => !$service->is_active]);

        return redirect()->route('dashboard.services')->with('success', 'تم تغيير حالة الخدمة');
    }
}