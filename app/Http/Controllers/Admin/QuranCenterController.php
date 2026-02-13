<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuranCenter;
use App\Models\Country;
use App\Models\City;
use Illuminate\Http\Request;

class QuranCenterController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $centers = QuranCenter::with(['country', 'city'])
            ->withCount('students')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.quran-centers.index', compact('centers'));
    }
    
    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $countries = Country::orderBy('name_ar')->get();
        return view('admin.quran-centers.create', compact('countries'));
    }
    
    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string'
        ]);
        
        QuranCenter::create($validated);
        return redirect()->route('admin.quran-centers.index')->with('success', 'تم إضافة المركز بنجاح');
    }
    
    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $center = QuranCenter::findOrFail($id);
        $countries = Country::orderBy('name_ar')->get();
        $cities = City::where('country_id', $center->country_id)->orderBy('name_ar')->get();
        
        return view('admin.quran-centers.edit', compact('center', 'countries', 'cities'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'city_id' => 'required|exists:cities,id',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string'
        ]);
        
        $center = QuranCenter::findOrFail($id);
        $center->update($validated);
        
        return redirect()->route('admin.quran-centers.index')->with('success', 'تم تحديث المركز بنجاح');
    }
    
    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        QuranCenter::findOrFail($id)->delete();
        return redirect()->route('admin.quran-centers.index')->with('success', 'تم حذف المركز بنجاح');
    }
}