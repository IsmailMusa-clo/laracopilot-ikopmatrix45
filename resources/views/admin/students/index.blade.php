@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إدارة الطلاب</h1>
            <p class="text-gray-600 mt-1">قائمة جميع الطلاب في النظام</p>
        </div>
        <a href="{{ route('admin.students.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg shadow-lg transition duration-300 flex items-center">
            <i class="fas fa-plus ml-2"></i>
            إضافة طالب جديد
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-6">
    <table id="studentsTable" class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الاسم</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البريد الإلكتروني</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المركز القرآني</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المعلم</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الهاتف</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">النوع</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">ولي الأمر</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $student)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">{{ $student->id }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center text-white font-bold ml-3">
                            {{ substr($student->user->name, 0, 2) }}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">{{ $student->user->name }}</p>
                            <p class="text-xs text-gray-500">طالب قرآن كريم</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $student->user->email }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $student->quranCenter->name_ar }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $student->teacher->user->name }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $student->phone ?? '-' }}</td>
                <td class="px-6 py-4">
                    @if($student->is_sponsored)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            <i class="fas fa-check-circle ml-1"></i> مكفول
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            <i class="fas fa-times-circle ml-1"></i> غير مكفول
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $student->guardian_name ?? '-' }}</td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.students.edit', $student->id) }}" class="text-blue-600 hover:text-blue-800 ml-3">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('هل أنت متأكد من حذف هذا الطالب؟')">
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
    $('#studentsTable').DataTable({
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
                    columns: [0, 1, 2, 3, 4, 5, 6, 7]
                }
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded ml-2',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7]
                }
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5, 6, 7]
                }
            }
        ]
    });
});
</script>
@endpush