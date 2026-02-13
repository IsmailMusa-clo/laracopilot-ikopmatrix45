@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">المراكز القرآنية</h1>
            <p class="text-gray-600 mt-1">إدارة جميع المراكز القرآنية في النظام</p>
        </div>
        <a href="{{ route('admin.quran-centers.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg shadow-lg transition duration-300 flex items-center">
            <i class="fas fa-plus ml-2"></i>
            إضافة مركز جديد
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-6">
    <table id="centersTable" class="w-full">
        <thead>
            <tr class="bg-gray-50">
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">اسم المركز</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الدولة</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">المدينة</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">الهاتف</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">البريد الإلكتروني</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عدد الطلاب</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @foreach($centers as $center)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-6 py-4 text-sm text-gray-900">{{ $center->id }}</td>
                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $center->name_ar }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $center->country->name_ar ?? 'غير محدد' }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $center->city->name_ar ?? 'غير محدد' }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $center->phone ?? '-' }}</td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $center->email ?? '-' }}</td>
                <td class="px-6 py-4 text-center">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        {{ $center->students_count }}
                    </span>
                </td>
                <td class="px-6 py-4 text-center">
                    <a href="{{ route('admin.quran-centers.edit', $center->id) }}" class="text-blue-600 hover:text-blue-800 ml-3">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                    <form action="{{ route('admin.quran-centers.destroy', $center->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('هل أنت متأكد من حذف هذا المركز؟')">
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
    $('#centersTable').DataTable({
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
                className: 'bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded ml-2'
            },
            {
                extend: 'pdf',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded ml-2'
            },
            {
                extend: 'print',
                text: '<i class="fas fa-print"></i> طباعة',
                className: 'bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded'
            }
        ]
    });
});
</script>
@endpush