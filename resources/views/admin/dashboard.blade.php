@extends('layouts.admin')

@section('content')
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">لوحة التحكم الرئيسية</h1>
    <p class="text-gray-600">مرحباً {{ session('user_name') }}، نظرة عامة على النظام</p>
</div>

<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">إجمالي المراكز</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalCenters }}</h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-mosque text-blue-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">إجمالي المعلمين</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalTeachers }}</h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-chalkboard-teacher text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">إجمالي الطلاب</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalStudents }}</h3>
            </div>
            <div class="bg-purple-100 rounded-full p-4">
                <i class="fas fa-user-graduate text-purple-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-emerald-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">الطلاب المكفولون</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $sponsoredStudents }}</h3>
                <p class="text-xs text-gray-500 mt-1">غير مكفولين: {{ $nonSponsoredStudents }}</p>
            </div>
            <div class="bg-emerald-100 rounded-full p-4">
                <i class="fas fa-hand-holding-heart text-emerald-500 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Top Centers -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">أفضل المراكز (عدد الطلاب)</h3>
        <div class="space-y-4">
            @foreach($topCenters as $center)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white font-bold ml-3">
                        {{ $loop->iteration }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $center->name_ar }}</p>
                        <p class="text-sm text-gray-500">{{ $center->city->name_ar ?? 'غير محدد' }}</p>
                    </div>
                </div>
                <div class="text-left">
                    <p class="text-2xl font-bold text-emerald-600">{{ $center->students_count }}</p>
                    <p class="text-xs text-gray-500">طالب</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Grade Distribution -->
    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">توزيع التقديرات</h3>
        <div class="space-y-3">
            @foreach(['A' => 'ممتاز', 'B' => 'جيد جداً', 'C' => 'جيد', 'D' => 'مقبول', 'F' => 'راسب'] as $grade => $label)
            @php
                $count = $gradeDistribution->where('grade', $grade)->first()->count ?? 0;
                $total = $gradeDistribution->sum('count');
                $percentage = $total > 0 ? round(($count / $total) * 100, 1) : 0;
            @endphp
            <div>
                <div class="flex items-center justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">{{ $label }} ({{ $grade }})</span>
                    <span class="text-sm text-gray-600">{{ $count }} ({{ $percentage }}%)</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-emerald-600 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recent Progress Table -->
<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-xl font-bold text-gray-800 mb-4">آخر التقييمات الشهرية</h3>
    <table id="recentProgressTable" class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الطالب</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المعلم</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الشهر/السنة</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">التقدير</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ التسليم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentProgress as $progress)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">{{ $progress->student->user->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $progress->teacher->user->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $progress->month }}/{{ $progress->year }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded text-xs font-semibold
                        @if($progress->grade === 'A') bg-green-100 text-green-800
                        @elseif($progress->grade === 'B') bg-blue-100 text-blue-800
                        @elseif($progress->grade === 'C') bg-yellow-100 text-yellow-800
                        @elseif($progress->grade === 'D') bg-orange-100 text-orange-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ $progress->grade }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $progress->submitted_at ? $progress->submitted_at->format('Y-m-d') : 'لم يتم التسليم' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#recentProgressTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json"
        },
        "order": [[4, "desc"]],
        "pageLength": 10
    });
});
</script>
@endpush