@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">التقييمات الشهرية</h1>
            <p class="text-gray-600 mt-1">متابعة تقدم الطلاب الشهري في حفظ القرآن الكريم</p>
        </div>
        <a href="{{ route('admin.monthly-progress.create') }}" class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg shadow-lg transition duration-300 flex items-center">
            <i class="fas fa-plus ml-2"></i>
            إضافة تقييم شهري
        </a>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">تقدير A (ممتاز)</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $progress->where('grade', 'A')->count() }}</h3>
            </div>
            <div class="bg-green-100 rounded-full p-4">
                <i class="fas fa-star text-green-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">تقدير B (جيد جداً)</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $progress->where('grade', 'B')->count() }}</h3>
            </div>
            <div class="bg-blue-100 rounded-full p-4">
                <i class="fas fa-star text-blue-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">تقدير C (جيد)</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $progress->where('grade', 'C')->count() }}</h3>
            </div>
            <div class="bg-yellow-100 rounded-full p-4">
                <i class="fas fa-star text-yellow-500 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 border-r-4 border-teal-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm mb-1">إجمالي التقييمات</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $progress->count() }}</h3>
            </div>
            <div class="bg-teal-100 rounded-full p-4">
                <i class="fas fa-tasks text-teal-500 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-6">
    <table id="progressTable" class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الطالب</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المعلم</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الشهر/السنة</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">التقدير</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ التسليم</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($progress as $item)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">{{ $item->id }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center text-white font-bold ml-3">
                            {{ substr($item->student->user->name, 0, 2) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $item->student->user->name }}</p>
                            <p class="text-xs text-gray-500">{{ $item->student->user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="text-sm text-gray-900">{{ $item->teacher->user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $item->teacher->quranCenter->name_ar }}</p>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                        <i class="fas fa-calendar ml-1"></i>
                        {{ $item->month }}/{{ $item->year }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    @if($item->grade === 'A')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                            <i class="fas fa-star ml-1"></i> A - ممتاز
                        </span>
                    @elseif($item->grade === 'B')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                            <i class="fas fa-star ml-1"></i> B - جيد جداً
                        </span>
                    @elseif($item->grade === 'C')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                            <i class="fas fa-star ml-1"></i> C - جيد
                        </span>
                    @elseif($item->grade === 'D')
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800">
                            <i class="fas fa-star ml-1"></i> D - مقبول
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                            <i class="fas fa-times ml-1"></i> F - راسب
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    {{ $item->submitted_at ? $item->submitted_at->format('Y-m-d H:i') : 'لم يتم التسليم' }}
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.monthly-progress.show', $item->id) }}" class="text-teal-600 hover:text-teal-800">
                        <i class="fas fa-eye"></i> عرض التفاصيل
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#progressTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json"
        },
        "order": [[0, "desc"]],
        "pageLength": 20,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded ml-2',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                }
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded ml-2',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                }
            }
        ]
    });
});
</script>
@endpush