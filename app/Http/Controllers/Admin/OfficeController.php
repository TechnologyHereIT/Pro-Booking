<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\City;
use Illuminate\Http\Request;

class OfficeController extends Controller
{
    public function index()
    {
        $offices = Office::with('city')->latest()->get();
        $cities = City::all();
        return view('dashboard.offices', compact('offices', 'cities'));
    }

    public function edit($id)
    {
        $office = Office::findOrFail($id);
        return response()->json($office);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'type' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'price_per_day' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:5120'
        ]);

        $data = $request->only('name', 'city_id', 'type', 'capacity', 'price_per_hour', 'price_per_day', 'description');
        
        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('offices', 'public');
            $data['image'] = $imagePath;
        }

        Office::create($data);

        return back()->with('success', 'تم اضافة المكتب بنجاح');
    }

    public function update(Request $request, $id)
    {
        $office = Office::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:5120'
        ]);

        $data = $request->only('name', 'city_id', 'capacity', 'price_per_hour', 'description');

        if($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('offices', 'public');
            $data['image'] = $imagePath;
        }

        $office->update($data);

        return back()->with('success', 'تم تحديث بيانات المكتب بنجاح');
    }

    public function destroy($id)
    {
        $office = Office::findOrFail($id);
        $office->delete();

        return back()->with('success', 'تم حذف المكتب بنجاح');
    }
}