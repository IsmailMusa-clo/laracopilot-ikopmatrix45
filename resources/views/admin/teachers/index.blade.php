@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إدارة المعلمين</h1>
            <p class="text-gray-600 mt-1">قائمة جميع المعلمين في النظام</p>
        </div>
        <a href="{{ route('admin.teachers.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg shadow-lg transition duration-300 flex items-center">
            <i class="fas fa-plus ml-2"></i>
            إضافة معلم جديد
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-6">
    <table id="teachersTable" class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الاسم</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البريد الإلكتروني</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المركز القرآني</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الهاتف</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">التخصص</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عدد الطلاب</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الشهادة</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">{{ $teacher->id }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-emerald-500 rounded-full flex items-center justify-center text-white font-bold ml-3">
                            {{ substr($teacher->user->name, 0, 2) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $teacher->user->name }}</p>
                            <p class="text-xs text-gray-500">معلم قرآن كريم</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $teacher->user->email }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $teacher->quranCenter->name_ar }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $teacher->phone ?? '-' }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $teacher->specialization ?? '-' }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">
                        {{ $teacher->students_count }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    @if($teacher->certificate_file_path)
                        <a href="/storage/{{ $teacher->certificate_file_path }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-file-pdf"></i>
                        </a>
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="text-blue-600 hover:text-blue-800 ml-3">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('هل أنت متأكد من حذف هذا المعلم؟')">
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
    $('#teachersTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/ar.json"
        },
        "order": [[0, "desc"]],
        "pageLength": 25,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded ml-2',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6]
                }
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded ml-2',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6]
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6]
                }
            }
        ]
    });
});
</script>
@endpush