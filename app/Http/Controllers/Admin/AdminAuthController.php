<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'admin@qurancenter.com' => ['password' => 'admin123', 'role' => 'admin'],
            'teacher@qurancenter.com' => ['password' => 'teacher123', 'role' => 'teacher'],
            'student@qurancenter.com' => ['password' => 'student123', 'role' => 'student']
        ];
        
        if (isset($credentials[$request->email]) && 
            $credentials[$request->email]['password'] === $request->password) {
            
            $role = $credentials[$request->email]['role'];
            
            session([
                'user_logged_in' => true,
                'user_name' => explode('@', $request->email)[0],
                'user_email' => $request->email,
                'user_role' => $role
            ]);
            
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'teacher') {
                return redirect()->route('teacher.dashboard');
            } else {
                return redirect()->route('student.dashboard');
            }
        }
        
        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
    }

    public function logout()
    {
        session()->forget(['user_logged_in', 'user_name', 'user_email', 'user_role']);
        return redirect()->route('admin.login');
    }
}