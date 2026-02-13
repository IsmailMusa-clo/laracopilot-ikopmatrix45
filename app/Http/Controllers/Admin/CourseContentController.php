<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSection;
use App\Models\CourseContent;
use Illuminate\Http\Request;

class CourseContentController extends Controller
{
    public function index($sectionId)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $section = CourseSection::with('course')->findOrFail($sectionId);
        $contents = CourseContent::where('course_section_id', $sectionId)
            ->orderBy('order')
            ->get();
        
        return view('admin.course-content.index', compact('section', 'contents'));
    }
    
    public function create($sectionId)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $section = CourseSection::with('course')->findOrFail($sectionId);
        return view('admin.course-content.create', compact('section'));
    }
    
    public function store(Request $request, $sectionId)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_type' => 'required|in:text,video,audio,pdf,quiz',
            'content_text' => 'nullable|string',
            'content_file' => 'nullable|file|max:10240',
            'order' => 'required|integer|min:0'
        ]);
        
        $filePath = null;
        if ($request->hasFile('content_file')) {
            $file = $request->file('content_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('course-content', $fileName, 'public');
        }
        
        CourseContent::create([
            'course_section_id' => $sectionId,
            'title_ar' => $validated['title_ar'],
            'title_en' => $validated['title_en'],
            'content_type' => $validated['content_type'],
            'content_text' => $validated['content_text'],
            'content_file_path' => $filePath,
            'order' => $validated['order']
        ]);
        
        return redirect()->route('admin.course-content.index', $sectionId)->with('success', 'تم إضافة المحتوى بنجاح');
    }
    
    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $content = CourseContent::with('section.course')->findOrFail($id);
        return view('admin.course-content.edit', compact('content'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'nullable|string|max:255',
            'content_type' => 'required|in:text,video,audio,pdf,quiz',
            'content_text' => 'nullable|string',
            'content_file' => 'nullable|file|max:10240',
            'order' => 'required|integer|min:0'
        ]);
        
        $content = CourseContent::findOrFail($id);
        
        $updateData = [
            'title_ar' => $validated['title_ar'],
            'title_en' => $validated['title_en'],
            'content_type' => $validated['content_type'],
            'content_text' => $validated['content_text'],
            'order' => $validated['order']
        ];
        
        if ($request->hasFile('content_file')) {
            $file = $request->file('content_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $updateData['content_file_path'] = $file->storeAs('course-content', $fileName, 'public');
        }
        
        $content->update($updateData);
        
        return redirect()->route('admin.course-content.index', $content->course_section_id)->with('success', 'تم تحديث المحتوى بنجاح');
    }
    
    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $content = CourseContent::findOrFail($id);
        $sectionId = $content->course_section_id;
        $content->delete();
        
        return redirect()->route('admin.course-content.index', $sectionId)->with('success', 'تم حذف المحتوى بنجاح');
    }
}