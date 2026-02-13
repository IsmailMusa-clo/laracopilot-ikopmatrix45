<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MonthlyProgress;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Surah;
use Illuminate\Http\Request;

class MonthlyProgressController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $progress = MonthlyProgress::with(['student.user', 'teacher.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.monthly-progress.index', compact('progress'));
    }
    
    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $students = Student::with('user')->get();
        $teachers = Teacher::with('user')->get();
        $surahs = Surah::orderBy('number')->get();
        
        return view('admin.monthly-progress.create', compact('students', 'teachers', 'surahs'));
    }
    
    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'teacher_id' => 'required|exists:teachers,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'grade' => 'required|in:A,B,C,D,F',
            'notes' => 'nullable|string'
        ]);
        
        $validated['submitted_at'] = now();
        MonthlyProgress::create($validated);
        
        return redirect()->route('admin.monthly-progress.index')->with('success', 'تم إضافة التقييم الشهري بنجاح');
    }
    
    public function show($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $progress = MonthlyProgress::with(['student.user', 'teacher.user', 'details.surah'])
            ->findOrFail($id);
        
        return view('admin.monthly-progress.show', compact('progress'));
    }
}