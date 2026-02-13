@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.monthly-progress.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">تفاصيل التقييم الشهري</h1>
            <p class="text-gray-600 mt-1">معلومات شاملة عن تقييم الطالب</p>
        </div>
    </div>
</div>

<!-- Student Info Card -->
<div class="bg-gradient-to-r from-purple-500 to-purple-700 rounded-lg shadow-xl p-8 mb-6 text-white">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-purple-600 text-3xl font-bold ml-6">
                {{ substr($progress->student->user->name, 0, 2) }}
            </div>
            <div>
                <h2 class="text-3xl font-bold mb-2">{{ $progress->student->user->name }}</h2>
                <p class="text-purple-100 text-lg">{{ $progress->student->user->email }}</p>
                <p class="text-purple-200 mt-1">
                    <i class="fas fa-mosque ml-1"></i>
                    {{ $progress->student->quranCenter->name_ar }}
                </p>
            </div>
        </div>
        <div class="text-left">
            <div class="text-6xl font-bold mb-2">{{ $progress->grade }}</div>
            @if($progress->grade === 'A')
                <div class="text-2xl">ممتاز</div>
            @elseif($progress->grade === 'B')
                <div class="text-2xl">جيد جداً</div>
            @elseif($progress->grade === 'C')
                <div class="text-2xl">جيد</div>
            @elseif($progress->grade === 'D')
                <div class="text-2xl">مقبول</div>
            @else
                <div class="text-2xl">راسب</div>
            @endif
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Period Info -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center ml-4">
                <i class="fas fa-calendar-alt text-teal-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">فترة التقييم</p>
                <p class="text-xl font-bold text-gray-800">{{ $progress->month }}/{{ $progress->year }}</p>
            </div>
        </div>
    </div>

    <!-- Teacher Info -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center ml-4">
                <i class="fas fa-chalkboard-teacher text-emerald-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">المعلم المقيّم</p>
                <p class="text-xl font-bold text-gray-800">{{ $progress->teacher->user->name }}</p>
            </div>
        </div>
    </div>

    <!-- Submission Date -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <div class="flex items-center mb-4">
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center ml-4">
                <i class="fas fa-clock text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">تاريخ التسليم</p>
                <p class="text-xl font-bold text-gray-800">{{ $progress->submitted_at ? $progress->submitted_at->format('Y-m-d') : 'لم يتم' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Notes Section -->
@if($progress->notes)
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-comment-dots text-teal-600 ml-2"></i>
        ملاحظات المعلم
    </h3>
    <div class="bg-gray-50 rounded-lg p-6 border-r-4 border-teal-500">
        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $progress->notes }}</p>
    </div>
</div>
@endif

<!-- Progress Details (Surahs) -->
@if($progress->details && $progress->details->count() > 0)
<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-book-quran text-emerald-600 ml-2"></i>
        السور المحفوظة
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($progress->details as $detail)
        <div class="bg-gradient-to-br from-emerald-50 to-teal-50 rounded-lg p-4 border border-emerald-200">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <p class="text-lg font-bold text-emerald-800">{{ $detail->surah->name_ar }}</p>
                    <p class="text-sm text-emerald-600">{{ $detail->surah->name_en }}</p>
                </div>
                <div class="w-10 h-10 bg-emerald-500 text-white rounded-full flex items-center justify-center font-bold">
                    {{ $detail->surah->number }}
                </div>
            </div>
            <div class="text-sm text-gray-600 mt-2">
                <div class="flex justify-between">
                    <span>من آية:</span>
                    <span class="font-semibold">{{ $detail->from_verse }}</span>
                </div>
                <div class="flex justify-between mt-1">
                    <span>إلى آية:</span>
                    <span class="font-semibold">{{ $detail->to_verse }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Action Buttons -->
<div class="flex justify-end gap-4 mt-6">
    <a href="{{ route('admin.monthly-progress.index') }}" 
        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition duration-300">
        <i class="fas fa-arrow-right ml-2"></i>
        العودة للقائمة
    </a>
    <button onclick="window.print()" 
        class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg transition duration-300">
        <i class="fas fa-print ml-2"></i>
        طباعة التقرير
    </button>
</div>
@endsection