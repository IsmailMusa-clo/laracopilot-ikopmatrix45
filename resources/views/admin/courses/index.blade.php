@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إدارة الدورات التعليمية</h1>
            <p class="text-gray-600 mt-1">جميع دورات تعليم القرآن الكريم والعلوم الشرعية</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg shadow-lg transition duration-300 flex items-center">
            <i class="fas fa-plus ml-2"></i>
            إضافة دورة جديدة
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-6">
    <table id="coursesTable" class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عنوان الدورة</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المستوى</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عدد الأقسام</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الحالة</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاريخ الإنشاء</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $course)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">{{ $course->id }}</td>
                <td class="px-6 py-4">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $course->title_ar }}</p>
                        @if($course->title_en)
                            <p class="text-xs text-gray-500">{{ $course->title_en }}</p>
                        @endif
                    </div>
                </td>
                <td class="px-6 py-4">
                    @if($course->level === 'beginner')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-star ml-1"></i> مبتدئ
                        </span>
                    @elseif($course->level === 'intermediate')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-star ml-1"></i><i class="fas fa-star ml-1"></i> متوسط
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            <i class="fas fa-star ml-1"></i><i class="fas fa-star ml-1"></i><i class="fas fa-star ml-1"></i> متقدم
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.course-sections.index', $course->id) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800 hover:bg-indigo-200">
                        <i class="fas fa-folder ml-1"></i>
                        {{ $course->sections_count }}
                    </a>
                </td>
                <td class="px-6 py-4">
                    @if($course->is_active)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle ml-1"></i> نشط
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            <i class="fas fa-pause-circle ml-1"></i> غير نشط
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">{{ $course->created_at->format('Y-m-d') }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.course-sections.index', $course->id) }}" class="text-indigo-600 hover:text-indigo-800 ml-3" title="الأقسام">
                        <i class="fas fa-folder-open"></i>
                    </a>
                    <a href="{{ route('admin.courses.edit', $course->id) }}" class="text-blue-600 hover:text-blue-800 ml-3">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('هل أنت متأكد من حذف هذه الدورة؟')">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                    </form>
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
    $('#coursesTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json"
        },
        "order": [[0, "desc"]],
        "pageLength": 15,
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