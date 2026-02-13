@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.courses.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إضافة دورة تعليمية جديدة</h1>
            <p class="text-gray-600 mt-1">أنشئ دورة قرآنية أو شرعية جديدة</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl">
    <form action="{{ route('admin.courses.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Arabic Title -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-book ml-1 text-blue-600"></i>
                    عنوان الدورة (عربي) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title_ar" value="{{ old('title_ar') }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title_ar') border-red-500 @enderror" 
                    placeholder="مثال: دورة حفظ القرآن الكريم" required>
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
                <input type="text" name="title_en" value="{{ old('title_en') }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('title_en') border-red-500 @enderror" 
                    placeholder="Example: Quran Memorization Course">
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
                    <option value="beginner" {{ old('level') == 'beginner' ? 'selected' : '' }}>مبتدئ</option>
                    <option value="intermediate" {{ old('level') == 'intermediate' ? 'selected' : '' }}>متوسط</option>
                    <option value="advanced" {{ old('level') == 'advanced' ? 'selected' : '' }}>متقدم</option>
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
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>نشط</option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>غير نشط</option>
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
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror" 
                placeholder="أدخل وصفاً تفصيلياً للدورة، الأهداف، المحتوى المتوقع، والمتطلبات">{{ old('description') }}</textarea>
            @error('description')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-blue-50 border-r-4 border-blue-500 p-4 rounded">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-500 text-xl"></i>
                </div>
                <div class="mr-3">
                    <p class="text-sm text-blue-800 font-semibold">معلومة هامة</p>
                    <p class="text-sm text-blue-700 mt-1">بعد إنشاء الدورة، يمكنك إضافة الأقسام والمحتوى التعليمي (دروس، فيديوهات، ملفات PDF، اختبارات) من صفحة إدارة الدورة.</p>
                </div>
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
                حفظ الدورة
            </button>
        </div>
    </form>
</div>
@endsection