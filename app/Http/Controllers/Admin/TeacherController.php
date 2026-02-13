<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\QuranCenter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $teachers = Teacher::with(['user', 'quranCenter'])
            ->withCount('students')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('admin.teachers.index', compact('teachers'));
    }
    
    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $centers = QuranCenter::orderBy('name_ar')->get();
        return view('admin.teachers.create', compact('centers'));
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
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048'
        ]);
        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'teacher'
        ]);
        
        $certificatePath = null;
        if ($request->hasFile('certificate_file')) {
            $file = $request->file('certificate_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $certificatePath = $file->storeAs('certificates/teachers', $fileName, 'public');
        }
        
        Teacher::create([
            'user_id' => $user->id,
            'quran_center_id' => $validated['quran_center_id'],
            'phone' => $validated['phone'],
            'specialization' => $validated['specialization'],
            'certificate_file_path' => $certificatePath
        ]);
        
        return redirect()->route('admin.teachers.index')->with('success', 'تم إضافة المعلم بنجاح');
    }
    
    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $teacher = Teacher::with('user')->findOrFail($id);
        $centers = QuranCenter::orderBy('name_ar')->get();
        
        return view('admin.teachers.edit', compact('teacher', 'centers'));
    }
    
    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $teacher = Teacher::with('user')->findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'password' => 'nullable|string|min:6',
            'quran_center_id' => 'required|exists:quran_centers,id',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string|max:255',
            'certificate_file' => 'nullable|file|mimes:pdf,jpg,png|max:2048'
        ]);
        
        $teacher->user->update([
            'name' => $validated['name'],
            'email' => $validated['email']
        ]);
        
        if ($validated['password']) {
            $teacher->user->update(['password' => Hash::make($validated['password'])]);
        }
        
        $updateData = [
            'quran_center_id' => $validated['quran_center_id'],
            'phone' => $validated['phone'],
            'specialization' => $validated['specialization']
        ];
        
        if ($request->hasFile('certificate_file')) {
            $file = $request->file('certificate_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $updateData['certificate_file_path'] = $file->storeAs('certificates/teachers', $fileName, 'public');
        }
        
        $teacher->update($updateData);
        
        return redirect()->route('admin.teachers.index')->with('success', 'تم تحديث بيانات المعلم بنجاح');
    }
    
    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $teacher = Teacher::findOrFail($id);
        $teacher->user->delete();
        $teacher->delete();
        
        return redirect()->route('admin.teachers.index')->with('success', 'تم حذف المعلم بنجاح');
    }
}