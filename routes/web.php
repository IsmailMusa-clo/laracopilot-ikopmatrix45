<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\QuranCenterController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\CourseSectionController;
use App\Http\Controllers\Admin\CourseContentController;
use App\Http\Controllers\Admin\MonthlyProgressController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use App\Http\Controllers\Teacher\TeacherStudentController;
use App\Http\Controllers\Teacher\TeacherProgressController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentProgressController;

Route::get('/', function () { return view('welcome'); });

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Routes
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// Quran Centers Management
Route::get('/admin/quran-centers', [QuranCenterController::class, 'index'])->name('admin.quran-centers.index');
Route::get('/admin/quran-centers/create', [QuranCenterController::class, 'create'])->name('admin.quran-centers.create');
Route::post('/admin/quran-centers', [QuranCenterController::class, 'store'])->name('admin.quran-centers.store');
Route::get('/admin/quran-centers/{id}/edit', [QuranCenterController::class, 'edit'])->name('admin.quran-centers.edit');
Route::put('/admin/quran-centers/{id}', [QuranCenterController::class, 'update'])->name('admin.quran-centers.update');
Route::delete('/admin/quran-centers/{id}', [QuranCenterController::class, 'destroy'])->name('admin.quran-centers.destroy');

// Teachers Management
Route::get('/admin/teachers', [TeacherController::class, 'index'])->name('admin.teachers.index');
Route::get('/admin/teachers/create', [TeacherController::class, 'create'])->name('admin.teachers.create');
Route::post('/admin/teachers', [TeacherController::class, 'store'])->name('admin.teachers.store');
Route::get('/admin/teachers/{id}/edit', [TeacherController::class, 'edit'])->name('admin.teachers.edit');
Route::put('/admin/teachers/{id}', [TeacherController::class, 'update'])->name('admin.teachers.update');
Route::delete('/admin/teachers/{id}', [TeacherController::class, 'destroy'])->name('admin.teachers.destroy');

// Students Management
Route::get('/admin/students', [StudentController::class, 'index'])->name('admin.students.index');
Route::get('/admin/students/create', [StudentController::class, 'create'])->name('admin.students.create');
Route::post('/admin/students', [StudentController::class, 'store'])->name('admin.students.store');
Route::get('/admin/students/{id}/edit', [StudentController::class, 'edit'])->name('admin.students.edit');
Route::put('/admin/students/{id}', [StudentController::class, 'update'])->name('admin.students.update');
Route::delete('/admin/students/{id}', [StudentController::class, 'destroy'])->name('admin.students.destroy');

// Courses Management
Route::get('/admin/courses', [CourseController::class, 'index'])->name('admin.courses.index');
Route::get('/admin/courses/create', [CourseController::class, 'create'])->name('admin.courses.create');
Route::post('/admin/courses', [CourseController::class, 'store'])->name('admin.courses.store');
Route::get('/admin/courses/{id}/edit', [CourseController::class, 'edit'])->name('admin.courses.edit');
Route::put('/admin/courses/{id}', [CourseController::class, 'update'])->name('admin.courses.update');
Route::delete('/admin/courses/{id}', [CourseController::class, 'destroy'])->name('admin.courses.destroy');

// Course Sections Management
Route::get('/admin/courses/{courseId}/sections', [CourseSectionController::class, 'index'])->name('admin.course-sections.index');
Route::get('/admin/courses/{courseId}/sections/create', [CourseSectionController::class, 'create'])->name('admin.course-sections.create');
Route::post('/admin/courses/{courseId}/sections', [CourseSectionController::class, 'store'])->name('admin.course-sections.store');
Route::get('/admin/sections/{id}/edit', [CourseSectionController::class, 'edit'])->name('admin.course-sections.edit');
Route::put('/admin/sections/{id}', [CourseSectionController::class, 'update'])->name('admin.course-sections.update');
Route::delete('/admin/sections/{id}', [CourseSectionController::class, 'destroy'])->name('admin.course-sections.destroy');

// Course Content Management
Route::get('/admin/sections/{sectionId}/content', [CourseContentController::class, 'index'])->name('admin.course-content.index');
Route::get('/admin/sections/{sectionId}/content/create', [CourseContentController::class, 'create'])->name('admin.course-content.create');
Route::post('/admin/sections/{sectionId}/content', [CourseContentController::class, 'store'])->name('admin.course-content.store');
Route::get('/admin/content/{id}/edit', [CourseContentController::class, 'edit'])->name('admin.course-content.edit');
Route::put('/admin/content/{id}', [CourseContentController::class, 'update'])->name('admin.course-content.update');
Route::delete('/admin/content/{id}', [CourseContentController::class, 'destroy'])->name('admin.course-content.destroy');

// Monthly Progress Management
Route::get('/admin/monthly-progress', [MonthlyProgressController::class, 'index'])->name('admin.monthly-progress.index');
Route::get('/admin/monthly-progress/create', [MonthlyProgressController::class, 'create'])->name('admin.monthly-progress.create');
Route::post('/admin/monthly-progress', [MonthlyProgressController::class, 'store'])->name('admin.monthly-progress.store');
Route::get('/admin/monthly-progress/{id}', [MonthlyProgressController::class, 'show'])->name('admin.monthly-progress.show');

// Teacher Routes
Route::get('/teacher/login', [AdminAuthController::class, 'showLogin'])->name('teacher.login');
Route::get('/teacher/dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
Route::get('/teacher/students', [TeacherStudentController::class, 'index'])->name('teacher.students.index');
Route::get('/teacher/students/{id}/progress', [TeacherProgressController::class, 'show'])->name('teacher.students.progress');
Route::post('/teacher/students/{id}/progress', [TeacherProgressController::class, 'store'])->name('teacher.progress.store');

// Student Routes
Route::get('/student/login', [AdminAuthController::class, 'showLogin'])->name('student.login');
Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
Route::get('/student/progress', [StudentProgressController::class, 'index'])->name('student.progress.index');