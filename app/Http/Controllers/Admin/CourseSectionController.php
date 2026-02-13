<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSection;
use Illuminate\Http\Request;

class CourseSectionController extends Controller
{
    public function index($courseId)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $course = Course::findOrFail($courseId);
        $sections = CourseSection::where('course_id', $courseId)
            ->orderBy('order')
            ->withCount('contents')
            ->get();
        
        return view('admin.course-sections.index', compact('course', 'sections'));
    }
    
    public function create($courseId)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $course = Course::findOrFail($courseId);
        return view('admin.course-sections.create', compact('course'));
    }
    
    public function store(Request $request, $courseId)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'order' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);
        
        $validated['course_id'] = $courseId;
        CourseSection::create($validated);
        
        return redirect()->route('admin.course-sections.index', $courseId)->with('success', 'تم إضافة القسم بنجاح');
    }
    
    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $section = CourseSection::with('course')->findOrFail($id);
        return view('admin.course-sections.edit', compact('section'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'order' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);
        
        $section = CourseSection::findOrFail($id);
        $section->update($validated);
        
        return redirect()->route('admin.course-sections.index', $section->course_id)->with('success', 'تم تحديث القسم بنجاح');
    }
    
    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $section = CourseSection::findOrFail($id);
        $courseId = $section->course_id;
        $section->delete();
        
        return redirect()->route('admin.course-sections.index', $courseId)->with('success', 'تم حذف القسم بنجاح');
    }
}