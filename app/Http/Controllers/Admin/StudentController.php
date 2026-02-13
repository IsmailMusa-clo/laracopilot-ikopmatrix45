<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\QuranCenter;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $students = Student::with(['user', 'quranCenter', 'teacher'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.students.index', compact('students'));
    }
    
    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $centers = QuranCenter::orderBy('name_ar')->get();
        $teachers = Teacher::with('user')->get();
        
        return view('admin.students.create', compact('centers', 'teachers'));
    }
    
    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'quran_center_id' => 'required|exists:quran_centers,id',
            'teacher_id' => 'required|exists:teachers,id',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'is_sponsored' => 'required|boolean',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048'
        ]);
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'student'
        ]);
        
        $certificatePath = null;
        if ($request->hasFile('certificate_file')) {
            $file = $request->file('certificate_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $certificatePath = $file->storeAs('certificates/students', $fileName, 'public');
        }
        
        Student::create([
            'user_id' => $user->id,
            'quran_center_id' => $validated['quran_center_id'],
            'teacher_id' => $validated['teacher_id'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'],
            'is_sponsored' => $validated['is_sponsored'],
            'guardian_name' => $validated['guardian_name'],
            'guardian_phone' => $validated['guardian_phone'],
            'certificate_file_path' => $certificatePath
        ]);
        
        return redirect()->route('admin.students.index')->with('success', 'تم إضافة الطالب بنجاح');
    }
    
    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $student = Student::with('user')->findOrFail($id);
        $centers = QuranCenter::orderBy('name_ar')->get();
        $teachers = Teacher::with('user')->get();
        
        return view('admin.students.edit', compact('student', 'centers', 'teachers'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $student = Student::with('user')->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->user_id,
            'password' => 'nullable|string|min:6',
            'quran_center_id' => 'required|exists:quran_centers,id',
            'teacher_id' => 'required|exists:teachers,id',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'is_sponsored' => 'required|boolean',
            'guardian_name' => 'nullable|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048'
        ]);
        
        $student->user->update([
            'name' => $validated['name'],
            'email' => $validated['email']
        ]);
        
        if ($validated['password']) {
            $student->user->update(['password' => Hash::make($validated['password'])]);
        }
        
        $updateData = [
            'quran_center_id' => $validated['quran_center_id'],
            'teacher_id' => $validated['teacher_id'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'],
            'is_sponsored' => $validated['is_sponsored'],
            'guardian_name' => $validated['guardian_name'],
            'guardian_phone' => $validated['guardian_phone']
        ];
        
        if ($request->hasFile('certificate_file')) {
            $file = $request->file('certificate_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $updateData['certificate_file_path'] = $file->storeAs('certificates/students', $fileName, 'public');
        }
        
        $student->update($updateData);
        
        return redirect()->route('admin.students.index')->with('success', 'تم تحديث بيانات الطالب بنجاح');
    }
    
    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $student = Student::findOrFail($id);
        $student->user->delete();
        $student->delete();
        
        return redirect()->route('admin.students.index')->with('success', 'تم حذف الطالب بنجاح');
    }
}