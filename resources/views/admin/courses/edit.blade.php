@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.courses.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">تعديل الدورة التعليمية</h1>
            <p class="text-gray-600 mt-1">تحديث بيانات الدورة: {{ $course->title_ar }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl">
    <form action="{{ route('admin.courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Arabic Title -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-book ml-1 text-blue-600"></i>
                    عنوان الدورة (عربي) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title_ar" value="{{ old('title_ar', $course->title_ar) }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title_ar') border-red-500 @enderror" 
                    required>
                @error('title_ar')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- English Title -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-book ml-1 text-blue-600"></i>
                    عنوان الدورة (English)
                </label>
                <input type="text" name="title_en" value="{{ old('title_en', $course->title_en) }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title_en') border-red-500 @enderror">
                @error('title_en')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Level -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-layer-group ml-1 text-blue-600"></i>
                    المستوى <span class="text-red-500">*</span>
                </label>
                <select name="level" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('level') border-red-500 @enderror" 
                    required>
                    <option value="">اختر المستوى</option>
                    <option value="beginner" {{ old('level', $course->level) == 'beginner' ? 'selected' : '' }}>مبتدئ</option>
                    <option value="intermediate" {{ old('level', $course->level) == 'intermediate' ? 'selected' : '' }}>متوسط</option>
                    <option value="advanced" {{ old('level', $course->level) == 'advanced' ? 'selected' : '' }}>متقدم</option>
                </select>
                @error('level')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-toggle-on ml-1 text-blue-600"></i>
                    حالة الدورة <span class="text-red-500">*</span>
                </label>
                <select name="is_active" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('is_active') border-red-500 @enderror" 
                    required>
                    <option value="1" {{ old('is_active', $course->is_active) == '1' ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ old('is_active', $course->is_active) == '0' ? 'selected' : '' }}>غير نشط</option>
                </select>
                @error('is_active')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Description -->
        <div class="mt-6">
            <label class="block text-gray-700 font-bold mb-2">
                <i class="fas fa-align-right ml-1 text-blue-600"></i>
                وصف الدورة
            </label>
            <textarea name="description" rows="5" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Quick Actions -->
        <div class="mt-6 bg-indigo-50 border-r-4 border-indigo-500 p-4 rounded">
            <p class="text-sm font-semibold text-indigo-800 mb-3">
                <i class="fas fa-tools ml-1"></i>
                إجراءات سريعة
            </p>
            <div class="flex gap-3">
                <a href="{{ route('admin.course-sections.index', $course->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded text-sm transition">
                    <i class="fas fa-folder-open ml-1"></i>
                    إدارة الأقسام
                </a>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
            <a href="{{ route('admin.courses.index') }}" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition duration-300">
                <i class="fas fa-times ml-2"></i>
                إلغاء
            </a>
            <button type="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg shadow-lg transition duration-300">
                <i class="fas fa-save ml-2"></i>
                تحديث الدورة
            </button>
        </div>
    </form>
</div>
@endsection