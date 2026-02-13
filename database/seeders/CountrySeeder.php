<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run()
    {
        $countries = [
            ['name_ar' => 'المملكة العربية السعودية', 'name_en' => 'Saudi Arabia', 'code' => 'SA'],
            ['name_ar' => 'الإمارات العربية المتحدة', 'name_en' => 'United Arab Emirates', 'code' => 'AE'],
            ['name_ar' => 'الكويت', 'name_en' => 'Kuwait', 'code' => 'KW'],
            ['name_ar' => 'قطر', 'name_en' => 'Qatar', 'code' => 'QA'],
            ['name_ar' => 'البحرين', 'name_en' => 'Bahrain', 'code' => 'BH'],
            ['name_ar' => 'عمان', 'name_en' => 'Oman', 'code' => 'OM'],
            ['name_ar' => 'مصر', 'name_en' => 'Egypt', 'code' => 'EG'],
            ['name_ar' => 'الأردن', 'name_en' => 'Jordan', 'code' => 'JO'],
            ['name_ar' => 'لبنان', 'name_en' => 'Lebanon', 'code' => 'LB'],
            ['name_ar' => 'سوريا', 'name_en' => 'Syria', 'code' => 'SY'],
            ['name_ar' => 'العراق', 'name_en' => 'Iraq', 'code' => 'IQ'],
            ['name_ar' => 'فلسطين', 'name_en' => 'Palestine', 'code' => 'PS'],
            ['name_ar' => 'اليمن', 'name_en' => 'Yemen', 'code' => 'YE'],
            ['name_ar' => 'المغرب', 'name_en' => 'Morocco', 'code' => 'MA'],
            ['name_ar' => 'الجزائر', 'name_en' => 'Algeria', 'code' => 'DZ'],
            ['name_ar' => 'تونس', 'name_en' => 'Tunisia', 'code' => 'TN'],
            ['name_ar' => 'ليبيا', 'name_en' => 'Libya', 'code' => 'LY'],
            ['name_ar' => 'السودان', 'name_en' => 'Sudan', 'code' => 'SD'],
            ['name_ar' => 'الصومال', 'name_en' => 'Somalia', 'code' => 'SO'],
            ['name_ar' => 'موريتانيا', 'name_en' => 'Mauritania', 'code' => 'MR'],
            ['name_ar' => 'جيبوتي', 'name_en' => 'Djibouti', 'code' => 'DJ'],
            ['name_ar' => 'جزر القمر', 'name_en' => 'Comoros', 'code' => 'KM'],
            ['name_ar' => 'تركيا', 'name_en' => 'Turkey', 'code' => 'TR'],
            ['name_ar' => 'إيران', 'name_en' => 'Iran', 'code' => 'IR'],
            ['name_ar' => 'أفغانستان', 'name_en' => 'Afghanistan', 'code' => 'AF'],
            ['name_ar' => 'باكستان', 'name_en' => 'Pakistan', 'code' => 'PK'],
            ['name_ar' => 'بنغلاديش', 'name_en' => 'Bangladesh', 'code' => 'BD'],
            ['name_ar' => 'إندونيسيا', 'name_en' => 'Indonesia', 'code' => 'ID'],
            ['name_ar' => 'ماليزيا', 'name_en' => 'Malaysia', 'code' => 'MY'],
            ['name_ar' => 'بروناي', 'name_en' => 'Brunei', 'code' => 'BN']
        ];

        foreach ($countries as $country) {
            Country::create($country);
        }
    }
}