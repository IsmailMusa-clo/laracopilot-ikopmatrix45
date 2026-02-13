<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - مركز القرآن الكريم</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap');
        body { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-400 via-teal-500 to-emerald-600 min-h-screen flex items-center justify-center">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            <!-- Logo & Title -->
            <div class="text-center mb-8">
                <div class="inline-block bg-white rounded-full p-6 shadow-2xl mb-4">
                    <i class="fas fa-quran text-emerald-600 text-6xl"></i>
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">مركز القرآن الكريم</h1>
                <p class="text-emerald-100 text-lg">نظام إدارة المراكز القرآنية</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">تسجيل الدخول</h2>
                
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="/admin/login" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">البريد الإلكتروني</label>
                        <div class="relative">
                            <span class="absolute right-4 top-3 text-gray-400">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" required
                                class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                                placeholder="أدخل البريد الإلكتروني">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">كلمة المرور</label>
                        <div class="relative">
                            <span class="absolute right-4 top-3 text-gray-400">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" required
                                class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition"
                                placeholder="أدخل كلمة المرور">
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold py-3 rounded-lg shadow-lg transition duration-300 transform hover:scale-105">
                        <i class="fas fa-sign-in-alt ml-2"></i>
                        تسجيل الدخول
                    </button>
                </form>
            </div>

            <!-- Test Credentials -->
            <div class="mt-8 bg-white bg-opacity-20 backdrop-blur-lg rounded-2xl p-6 text-white">
                <h3 class="font-bold text-lg mb-4 flex items-center">
                    <i class="fas fa-key ml-2"></i>
                    بيانات الدخول التجريبية
                </h3>
                <div class="space-y-3">
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <p class="text-sm font-semibold mb-1"><i class="fas fa-user-shield ml-1"></i> مدير النظام:</p>
                        <p class="text-sm">البريد: admin@qurancenter.com</p>
                        <p class="text-sm">كلمة المرور: admin123</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <p class="text-sm font-semibold mb-1"><i class="fas fa-chalkboard-teacher ml-1"></i> معلم:</p>
                        <p class="text-sm">البريد: teacher@qurancenter.com</p>
                        <p class="text-sm">كلمة المرور: teacher123</p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-lg p-3">
                        <p class="text-sm font-semibold mb-1"><i class="fas fa-user-graduate ml-1"></i> طالب:</p>
                        <p class="text-sm">البريد: student@qurancenter.com</p>
                        <p class="text-sm">كلمة المرور: student123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>