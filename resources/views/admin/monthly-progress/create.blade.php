@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.monthly-progress.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إضافة تقييم شهري جديد</h1>
            <p class="text-gray-600 mt-1">تسجيل تقييم شهري لتقدم الطالب في الحفظ</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl">
    <form action="{{ route('admin.monthly-progress.store') }}" method="POST">
        @csrf
        
        <!-- Student and Teacher Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-teal-500">
                <i class="fas fa-users ml-2 text-teal-600"></i>
                معلومات الطالب والمعلم
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Student -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-user-graduate ml-1 text-teal-600"></i>
                        الطالب <span class="text-red-500">*</span>
                    </label>
                    <select name="student_id" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('student_id') border-red-500 @enderror" 
                        required>
                        <option value="">اختر الطالب</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->user->name }} - {{ $student->quranCenter->name_ar }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Teacher -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-chalkboard-teacher ml-1 text-teal-600"></i>
                        المعلم المقيّم <span class="text-red-500">*</span>
                    </label>
                    <select name="teacher_id" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('teacher_id') border-red-500 @enderror" 
                        required>
                        <option value="">اختر المعلم</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->user->name }} - {{ $teacher->quranCenter->name_ar }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Period Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-teal-500">
                <i class="fas fa-calendar ml-2 text-teal-600"></i>
                فترة التقييم
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Month -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        الشهر <span class="text-red-500">*</span>
                    </label>
                    <select name="month" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('month') border-red-500 @enderror" 
                        required>
                        <option value="">اختر الشهر</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ old('month', date('n')) == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                    @error('month')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        السنة <span class="text-red-500">*</span>
                    </label>
                    <select name="year" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('year') border-red-500 @enderror" 
                        required>
                        <option value="">اختر السنة</option>
                        @for($year = date('Y'); $year >= 2020; $year--)
                            <option value="{{ $year }}" {{ old('year', date('Y')) == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                    @error('year')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Grade -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-star ml-1 text-teal-600"></i>
                        التقدير <span class="text-red-500">*</span>
                    </label>
                    <select name="grade" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('grade') border-red-500 @enderror" 
                        required>
                        <option value="">اختر التقدير</option>
                        <option value="A" {{ old('grade') == 'A' ? 'selected' : '' }}>A - ممتاز (90-100%)</option>
                        <option value="B" {{ old('grade') == 'B' ? 'selected' : '' }}>B - جيد جداً (80-89%)</option>
                        <option value="C" {{ old('grade') == 'C' ? 'selected' : '' }}>C - جيد (70-79%)</option>
                        <option value="D" {{ old('grade') == 'D' ? 'selected' : '' }}>D - مقبول (60-69%)</option>
                        <option value="F" {{ old('grade') == 'F' ? 'selected' : '' }}>F - راسب (أقل من 60%)</option>
                    </select>
                    @error('grade')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Notes Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-teal-500">
                <i class="fas fa-comment ml-2 text-teal-600"></i>
                ملاحظات وتعليقات
            </h3>
            
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    ملاحظات المعلم
                </label>
                <textarea name="notes" rows="5" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-teal-500 focus:border-teal-500 @error('notes') border-red-500 @enderror" 
                    placeholder="أدخل ملاحظات حول أداء الطالب، نقاط القوة والضعف، والتوصيات">{{ old('notes') }}</textarea>
                @error('notes')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Info Box -->
        <div class="bg-teal-50 border-r-4 border-teal-500 p-4 rounded mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-teal-500 text-xl"></i>
                </div>
                <div class="mr-3">
                    <p class="text-sm text-teal-800 font-semibold">معايير التقييم</p>
                    <ul class="text-sm text-teal-700 mt-2 list-disc list-inside">
                        <li><strong>A - ممتاز:</strong> إتقان كامل للحفظ والتجويد (90-100%)</li>
                        <li><strong>B - جيد جداً:</strong> حفظ جيد مع بعض الأخطاء البسيطة (80-89%)</li>
                        <li><strong>C - جيد:</strong> حفظ مقبول مع أخطاء متوسطة (70-79%)</li>
                        <li><strong>D - مقبول:</strong> حفظ ضعيف يحتاج تحسين (60-69%)</li>
                        <li><strong>F - راسب:</strong> لم يتم إتقان المطلوب (أقل من 60%)</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.monthly-progress.index') }}" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition duration-300">
                <i class="fas fa-times ml-2"></i>
                إلغاء
            </a>
            <button type="submit" 
                class="bg-teal-600 hover:bg-teal-700 text-white font-bold px-6 py-3 rounded-lg shadow-lg transition duration-300">
                <i class="fas fa-save ml-2"></i>
                حفظ التقييم
            </button>
        </div>
    </form>
</div>
@endsection