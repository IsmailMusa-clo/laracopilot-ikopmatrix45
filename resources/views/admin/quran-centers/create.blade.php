@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.quran-centers.index') }}" class="text-gray-600 hover:text-gray-800 ml-4">
            <i class="fas fa-arrow-right text-xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">إضافة مركز قرآني جديد</h1>
            <p class="text-gray-600 mt-1">املأ البيانات التالية لإضافة مركز قرآني جديد</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-lg p-8 max-w-4xl">
    <form action="{{ route('admin.quran-centers.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Arabic Name -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-mosque ml-1 text-emerald-600"></i>
                    اسم المركز (عربي) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name_ar" value="{{ old('name_ar') }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('name_ar') border-red-500 @enderror" 
                    placeholder="مثال: مركز النور لتحفيظ القرآن" required>
                @error('name_ar')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- English Name -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-mosque ml-1 text-emerald-600"></i>
                    اسم المركز (English)
                </label>
                <input type="text" name="name_en" value="{{ old('name_en') }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('name_en') border-red-500 @enderror" 
                    placeholder="Example: Al-Noor Quran Center">
                @error('name_en')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Country -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-globe ml-1 text-emerald-600"></i>
                    الدولة <span class="text-red-500">*</span>
                </label>
                <select name="country_id" id="countrySelect" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('country_id') border-red-500 @enderror" 
                    required>
                    <option value="">اختر الدولة</option>
                    @foreach($countries as $country)
                        <option value="{{ $country->id }}" {{ old('country_id') == $country->id ? 'selected' : '' }}>
                            {{ $country->name_ar }}
                        </option>
                    @endforeach
                </select>
                @error('country_id')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- City -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-map-marker-alt ml-1 text-emerald-600"></i>
                    المدينة <span class="text-red-500">*</span>
                </label>
                <select name="city_id" id="citySelect" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('city_id') border-red-500 @enderror" 
                    required>
                    <option value="">اختر المدينة</option>
                </select>
                @error('city_id')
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

            <!-- Email -->
            <div>
                <label class="block text-gray-700 font-bold mb-2">
                    <i class="fas fa-envelope ml-1 text-emerald-600"></i>
                    البريد الإلكتروني
                </label>
                <input type="email" name="email" value="{{ old('email') }}" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('email') border-red-500 @enderror" 
                    placeholder="info@center.com">
                @error('email')
                    <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Address -->
        <div class="mt-6">
            <label class="block text-gray-700 font-bold mb-2">
                <i class="fas fa-map ml-1 text-emerald-600"></i>
                العنوان التفصيلي
            </label>
            <textarea name="address" rows="3" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('address') border-red-500 @enderror" 
                placeholder="أدخل العنوان التفصيلي للمركز">{{ old('address') }}</textarea>
            @error('address')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Description -->
        <div class="mt-6">
            <label class="block text-gray-700 font-bold mb-2">
                <i class="fas fa-info-circle ml-1 text-emerald-600"></i>
                وصف المركز
            </label>
            <textarea name="description" rows="4" 
                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 @error('description') border-red-500 @enderror" 
                placeholder="معلومات إضافية عن المركز">{{ old('description') }}</textarea>
            @error('description')
                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="flex justify-end gap-4 mt-8">
            <a href="{{ route('admin.quran-centers.index') }}" 
                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition duration-300">
                <i class="fas fa-times ml-2"></i>
                إلغاء
            </a>
            <button type="submit" 
                class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-lg shadow-lg transition duration-300">
                <i class="fas fa-save ml-2"></i>
                حفظ المركز
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$('#countrySelect').change(function() {
    var countryId = $(this).val();
    $('#citySelect').html('<option value="">جاري التحميل...</option>');
    
    if(countryId) {
        // Simulated city loading - replace with actual AJAX call
        setTimeout(function() {
            $('#citySelect').html('<option value="">اختر المدينة</option><option value="1">الرياض</option><option value="2">جدة</option><option value="3">مكة المكرمة</option>');
        }, 500);
    } else {
        $('#citySelect').html('<option value="">اختر المدينة</option>');
    }
});
</script>
@endpush