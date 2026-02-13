<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $courses = Course::withCount('sections')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.courses.index', compact('courses'));
    }
    
    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        return view('admin.courses.create');
    }
    
    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'is_active' => 'required|boolean'
        ]);
        
        Course::create($validated);
        return redirect()->route('admin.courses.index')->with('success', 'تم إضافة الدورة بنجاح');
    }
    
    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $course = Course::findOrFail($id);
        return view('admin.courses.edit', compact('course'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|in:beginner,intermediate,advanced',
            'is_active' => 'required|boolean'
        ]);
        
        $course = Course::findOrFail($id);
        $course->update($validated);
        
        return redirect()->route('admin.courses.index')->with('success', 'تم تحديث الدورة بنجاح');
    }
    
    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        Course::findOrFail($id)->delete();
        return redirect()->route('admin.courses.index')->with('success', 'تم حذف الدورة بنجاح');
    }
}