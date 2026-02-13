@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.students.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">تعديل بيانات الطالب</h1>
            <p class="text-gray-600 mt-1">تحديث بيانات الطالب: {{ $student->user->name }}</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-8 max-w-5xl">
    <form action="{{ route('admin.students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Personal Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-purple-500">
                <i class="fas fa-user ml-2 text-purple-600"></i>
                المعلومات الشخصية
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        الاسم الكامل <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name', $student->user->name) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('name') border-red-500 @enderror" 
                        required>
                    @error('name')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-phone ml-1 text-purple-600"></i>
                        رقم الهاتف
                    </label>
                    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('phone') border-red-500 @enderror">
                    @error('phone')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-calendar ml-1 text-purple-600"></i>
                        تاريخ الميلاد
                    </label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('date_of_birth') border-red-500 @enderror">
                    @error('date_of_birth')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Student Type (Sponsored or Not) -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-hand-holding-heart ml-1 text-purple-600"></i>
                        نوع الطالب <span class="text-red-500">*</span>
                    </label>
                    <select name="is_sponsored" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('is_sponsored') border-red-500 @enderror" 
                        required>
                        <option value="">اختر نوع الطالب</option>
                        <option value="1" {{ old('is_sponsored', $student->is_sponsored) == '1' ? 'selected' : '' }}>مكفول</option>
                        <option value="0" {{ old('is_sponsored', $student->is_sponsored) == '0' ? 'selected' : '' }}>غير مكفول</option>
                    </select>
                    @error('is_sponsored')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Account Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-purple-500">
                <i class="fas fa-key ml-2 text-purple-600"></i>
                معلومات الحساب
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        البريد الإلكتروني <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email', $student->user->email) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('email') border-red-500 @enderror" 
                        required>
                    @error('email')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        كلمة المرور الجديدة
                    </label>
                    <input type="password" name="password" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('password') border-red-500 @enderror" 
                        placeholder="اتركه فارغاً إذا لم ترغب بالتغيير">
                    <p class="text-sm text-gray-500 mt-1">اترك فارغاً للإبقاء على كلمة المرور الحالية</p>
                    @error('password')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Study Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-purple-500">
                <i class="fas fa-graduation-cap ml-2 text-purple-600"></i>
                معلومات الدراسة
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Quran Center -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-mosque ml-1 text-purple-600"></i>
                        المركز القرآني <span class="text-red-500">*</span>
                    </label>
                    <select name="quran_center_id" id="centerSelect" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('quran_center_id') border-red-500 @enderror" 
                        required>
                        <option value="">اختر المركز القرآني</option>
                        @foreach($centers as $center)
                            <option value="{{ $center->id }}" {{ old('quran_center_id', $student->quran_center_id) == $center->id ? 'selected' : '' }}>
                                {{ $center->name_ar }}
                            </option>
                        @endforeach
                    </select>
                    @error('quran_center_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Teacher -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-chalkboard-teacher ml-1 text-purple-600"></i>
                        المعلم المشرف <span class="text-red-500">*</span>
                    </label>
                    <select name="teacher_id" id="teacherSelect" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('teacher_id') border-red-500 @enderror" 
                        required>
                        <option value="">اختر المعلم</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" data-center="{{ $teacher->quran_center_id }}" {{ old('teacher_id', $student->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->user->name }} - {{ $teacher->quranCenter->name_ar }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Certificate File -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-certificate ml-1 text-purple-600"></i>
                        شهادة التسجيل أو الهوية (PDF, JPG, PNG)
                    </label>
                    @if($student->certificate_file_path)
                        <div class="mb-2 p-3 bg-blue-50 rounded-lg">
                            <a href="/storage/{{ $student->certificate_file_path }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-file-pdf ml-1"></i>
                                عرض الشهادة الحالية
                            </a>
                        </div>
                    @endif
                    <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('certificate_file') border-red-500 @enderror">
                    <p class="text-sm text-gray-500 mt-1">الحد الأقصى: 2 ميجابايت</p>
                    @error('certificate_file')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Guardian Information Section -->
        <div class="mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-4 pb-2 border-b-2 border-purple-500">
                <i class="fas fa-users ml-2 text-purple-600"></i>
                معلومات ولي الأمر
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Guardian Name -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-user-tie ml-1 text-purple-600"></i>
                        اسم ولي الأمر
                    </label>
                    <input type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('guardian_name') border-red-500 @enderror">
                    @error('guardian_name')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Guardian Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2">
                        <i class="fas fa-phone ml-1 text-purple-600"></i>
                        هاتف ولي الأمر
                    </label>
                    <input type="text" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" 
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @error('guardian_phone') border-red-500 @enderror">
                    @error('guardian_phone')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-4 mt-8 pt-6 border-t">
            <a href="{{ route('admin.students.index') }}" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition duration-300">
                <i class="fas fa-times ml-2"></i>
                إلغاء
            </a>
            <button type="submit" 
                class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-3 rounded-lg shadow-lg transition duration-300">
                <i class="fas fa-save ml-2"></i>
                تحديث البيانات
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// Filter teachers based on selected center
$('#centerSelect').change(function() {
    var centerId = $(this).val();
    $('#teacherSelect option').each(function() {
        var teacherCenter = $(this).data('center');
        if (centerId && teacherCenter != centerId) {
            $(this).hide();
        } else {
            $(this).show();
        }
    });
});

// Trigger on page load if center is already selected
$(document).ready(function() {
    $('#centerSelect').trigger('change');
});
</script>
@endpush