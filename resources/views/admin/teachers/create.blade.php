@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.teachers.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إضافة معلم جديد</h1>
            <p class="text-gray-600 mt-1">املأ البيانات التالية لإضافة معلم قرآن كريم</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl">
    <form action="{{ route('admin.teachers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Personal Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-emerald-500">
                <i class="fas fa-user ml-2 text-emerald-600"></i>
                المعلومات الشخصية
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        الاسم الكامل <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('name') border-red-500 @enderror" 
                        placeholder="أحمد محمد عبدالله" required>
                    @error('name')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-phone ml-1 text-emerald-600"></i>
                        رقم الهاتف
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('phone') border-red-500 @enderror" 
                        placeholder="+966 50 123 4567">
                    @error('phone')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Specialization -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-book-open ml-1 text-emerald-600"></i>
                        التخصص
                    </label>
                    <input type="text" name="specialization" value="{{ old('specialization') }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('specialization') border-red-500 @enderror" 
                        placeholder="مثال: حفظ القرآن الكريم - القراءات العشر - التجويد">
                    @error('specialization')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Account Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-emerald-500">
                <i class="fas fa-key ml-2 text-emerald-600"></i>
                معلومات الحساب
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        البريد الإلكتروني <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('email') border-red-500 @enderror" 
                        placeholder="teacher@example.com" required>
                    @error('email')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        كلمة المرور <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('password') border-red-500 @enderror" 
                        placeholder="••••••••" required>
                    @error('password')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Work Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-emerald-500">
                <i class="fas fa-briefcase ml-2 text-emerald-600"></i>
                معلومات العمل
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Quran Center -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-mosque ml-1 text-emerald-600"></i>
                        المركز القرآني <span class="text-red-500">*</span>
                    </label>
                    <select name="quran_center_id" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('quran_center_id') border-red-500 @enderror" 
                        required>
                        <option value="">اختر المركز القرآني</option>
                        @foreach($centers as $center)
                            <option value="{{ $center->id }}" {{ old('quran_center_id') == $center->id ? 'selected' : '' }}>
                                {{ $center->name_ar }}
                            </option>
                        @endforeach
                    </select>
                    @error('quran_center_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Certificate File -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-certificate ml-1 text-emerald-600"></i>
                        شهادة الإجازة (PDF, JPG, PNG)
                    </label>
                    <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('certificate_file') border-red-500 @enderror">
                    <p class="text-sm text-gray-500 mt-1">الحد الأقصى: 2 ميجابايت</p>
                    @error('certificate_file')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
            <a href="{{ route('admin.teachers.index') }}" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition duration-300">
                <i class="fas fa-times ml-2"></i>
                إلغاء
            </a>
            <button type="submit" 
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-lg shadow-lg transition duration-300">
                <i class="fas fa-save ml-2"></i>
                حفظ المعلم
            </button>
        </div>
    </form>
</div>
@endsection