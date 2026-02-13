<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuranCenter;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\MonthlyProgress;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }
        
        $totalCenters = QuranCenter::count();
        $totalTeachers = Teacher::count();
        $totalStudents = Student::count();
        $sponsoredStudents = Student::where('is_sponsored', true)->count();
        $nonSponsoredStudents = Student::where('is_sponsored', false)->count();
        
        $recentProgress = MonthlyProgress::with(['student', 'teacher'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $topCenters = QuranCenter::withCount('students')
            ->orderBy('students_count', 'desc')
            ->limit(5)
            ->get();
        
        $gradeDistribution = MonthlyProgress::selectRaw('grade, COUNT(*) as count')
            ->groupBy('grade')
            ->get();
        
        return view('admin.dashboard', compact(
            'totalCenters',
            'totalTeachers',
            'totalStudents',
            'sponsoredStudents',
            'nonSponsoredStudents',
            'recentProgress',
            'topCenters',
            'gradeDistribution'
        ));
    }
}