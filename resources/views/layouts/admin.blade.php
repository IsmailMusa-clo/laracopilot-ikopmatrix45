<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - مركز القرآن الكريم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
        .dataTables_wrapper { direction: rtl; }
        .dataTables_filter { text-align: left; }
        .dataTables_paginate { text-align: left; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-emerald-700 to-emerald-900 text-white fixed h-full">
            <div class="p-6">
                <h1 class="text-2xl font-bold mb-8">مركز القرآن الكريم</h1>
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded hover:bg-emerald-600 transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600' : '' }}">
                        <i class="fas fa-chart-line ml-2"></i> لوحة التحكم
                    </a>
                    <a href="{{ route('admin.quran-centers.index') }}" class="block px-4 py-3 rounded hover:bg-emerald-600 transition {{ request()->routeIs('admin.quran-centers.*') ? 'bg-emerald-600' : '' }}">
                        <i class="fas fa-mosque ml-2"></i> المراكز القرآنية
                    </a>
                    <a href="{{ route('admin.teachers.index') }}" class="block px-4 py-3 rounded hover:bg-emerald-600 transition {{ request()->routeIs('admin.teachers.*') ? 'bg-emerald-600' : '' }}">
                        <i class="fas fa-chalkboard-teacher ml-2"></i> المعلمون
                    </a>
                    <a href="{{ route('admin.students.index') }}" class="block px-4 py-3 rounded hover:bg-emerald-600 transition {{ request()->routeIs('admin.students.*') ? 'bg-emerald-600' : '' }}">
                        <i class="fas fa-user-graduate ml-2"></i> الطلاب
                    </a>
                    <a href="{{ route('admin.courses.index') }}" class="block px-4 py-3 rounded hover:bg-emerald-600 transition {{ request()->routeIs('admin.courses.*') ? 'bg-emerald-600' : '' }}">
                        <i class="fas fa-book ml-2"></i> الدورات
                    </a>
                    <a href="{{ route('admin.monthly-progress.index') }}" class="block px-4 py-3 rounded hover:bg-emerald-600 transition {{ request()->routeIs('admin.monthly-progress.*') ? 'bg-emerald-600' : '' }}">
                        <i class="fas fa-tasks ml-2"></i> التقدم الشهري
                    </a>
                </nav>
            </div>
            <div class="absolute bottom-0 w-64 p-6 border-t border-emerald-600">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm">{{ session('user_name') }}</p>
                        <p class="text-xs text-emerald-300">مدير النظام</p>
                    </div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-emerald-300 hover:text-white">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="mr-64 flex-1 p-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    
    @stack('scripts')
</body>
</html>