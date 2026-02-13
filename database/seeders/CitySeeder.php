<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run()
    {
        $cities = [
            // Saudi Arabia Cities
            'SA' => [
                ['name_ar' => 'الرياض', 'name_en' => 'Riyadh'],
                ['name_ar' => 'جدة', 'name_en' => 'Jeddah'],
                ['name_ar' => 'مكة المكرمة', 'name_en' => 'Makkah'],
                ['name_ar' => 'المدينة المنورة', 'name_en' => 'Madinah'],
                ['name_ar' => 'الدمام', 'name_en' => 'Dammam'],
                ['name_ar' => 'الخبر', 'name_en' => 'Khobar'],
                ['name_ar' => 'الأحساء', 'name_en' => 'Al-Ahsa'],
                ['name_ar' => 'القطيف', 'name_en' => 'Qatif'],
                ['name_ar' => 'الطائف', 'name_en' => 'Taif'],
                ['name_ar' => 'بريدة', 'name_en' => 'Buraidah'],
                ['name_ar' => 'تبوك', 'name_en' => 'Tabuk'],
                ['name_ar' => 'خميس مشيط', 'name_en' => 'Khamis Mushait'],
                ['name_ar' => 'أبها', 'name_en' => 'Abha'],
                ['name_ar' => 'نجران', 'name_en' => 'Najran'],
                ['name_ar' => 'جازان', 'name_en' => 'Jazan'],
                ['name_ar' => 'حائل', 'name_en' => 'Hail'],
                ['name_ar' => 'ينبع', 'name_en' => 'Yanbu'],
                ['name_ar' => 'الجبيل', 'name_en' => 'Jubail']
            ],
            // UAE Cities
            'AE' => [
                ['name_ar' => 'دبي', 'name_en' => 'Dubai'],
                ['name_ar' => 'أبوظبي', 'name_en' => 'Abu Dhabi'],
                ['name_ar' => 'الشارقة', 'name_en' => 'Sharjah'],
                ['name_ar' => 'عجمان', 'name_en' => 'Ajman'],
                ['name_ar' => 'رأس الخيمة', 'name_en' => 'Ras Al Khaimah'],
                ['name_ar' => 'الفجيرة', 'name_en' => 'Fujairah'],
                ['name_ar' => 'أم القيوين', 'name_en' => 'Umm Al Quwain'],
                ['name_ar' => 'العين', 'name_en' => 'Al Ain']
            ],
            // Kuwait Cities
            'KW' => [
                ['name_ar' => 'مدينة الكويت', 'name_en' => 'Kuwait City'],
                ['name_ar' => 'الأحمدي', 'name_en' => 'Al Ahmadi'],
                ['name_ar' => 'حولي', 'name_en' => 'Hawalli'],
                ['name_ar' => 'الفروانية', 'name_en' => 'Farwaniya'],
                ['name_ar' => 'الجهراء', 'name_en' => 'Jahra'],
                ['name_ar' => 'مبارك الكبير', 'name_en' => 'Mubarak Al-Kabeer']
            ],
            // Qatar Cities
            'QA' => [
                ['name_ar' => 'الدوحة', 'name_en' => 'Doha'],
                ['name_ar' => 'الريان', 'name_en' => 'Al Rayyan'],
                ['name_ar' => 'الوكرة', 'name_en' => 'Al Wakrah'],
                ['name_ar' => 'الخور', 'name_en' => 'Al Khor'],
                ['name_ar' => 'دخان', 'name_en' => 'Dukhan']
            ],
            // Bahrain Cities
            'BH' => [
                ['name_ar' => 'المنامة', 'name_en' => 'Manama'],
                ['name_ar' => 'المحرق', 'name_en' => 'Muharraq'],
                ['name_ar' => 'الرفاع', 'name_en' => 'Riffa'],
                ['name_ar' => 'مدينة حمد', 'name_en' => 'Hamad Town'],
                ['name_ar' => 'مدينة عيسى', 'name_en' => 'Isa Town']
            ],
            // Oman Cities
            'OM' => [
                ['name_ar' => 'مسقط', 'name_en' => 'Muscat'],
                ['name_ar' => 'صلالة', 'name_en' => 'Salalah'],
                ['name_ar' => 'صحار', 'name_en' => 'Sohar'],
                ['name_ar' => 'نزوى', 'name_en' => 'Nizwa'],
                ['name_ar' => 'صور', 'name_en' => 'Sur'],
                ['name_ar' => 'البريمي', 'name_en' => 'Buraimi']
            ],
            // Egypt Cities
            'EG' => [
                ['name_ar' => 'القاهرة', 'name_en' => 'Cairo'],
                ['name_ar' => 'الإسكندرية', 'name_en' => 'Alexandria'],
                ['name_ar' => 'الجيزة', 'name_en' => 'Giza'],
                ['name_ar' => 'الأقصر', 'name_en' => 'Luxor'],
                ['name_ar' => 'أسوان', 'name_en' => 'Aswan'],
                ['name_ar' => 'بورسعيد', 'name_en' => 'Port Said'],
                ['name_ar' => 'السويس', 'name_en' => 'Suez'],
                ['name_ar' => 'طنطا', 'name_en' => 'Tanta'],
                ['name_ar' => 'المنصورة', 'name_en' => 'Mansoura'],
                ['name_ar' => 'أسيوط', 'name_en' => 'Asyut']
            ],
            // Jordan Cities
            'JO' => [
                ['name_ar' => 'عمّان', 'name_en' => 'Amman'],
                ['name_ar' => 'الزرقاء', 'name_en' => 'Zarqa'],
                ['name_ar' => 'إربد', 'name_en' => 'Irbid'],
                ['name_ar' => 'العقبة', 'name_en' => 'Aqaba'],
                ['name_ar' => 'السلط', 'name_en' => 'Salt'],
                ['name_ar' => 'مادبا', 'name_en' => 'Madaba'],
                ['name_ar' => 'الكرك', 'name_en' => 'Karak']
            ],
            // Lebanon Cities
            'LB' => [
                ['name_ar' => 'بيروت', 'name_en' => 'Beirut'],
                ['name_ar' => 'طرابلس', 'name_en' => 'Tripoli'],
                ['name_ar' => 'صيدا', 'name_en' => 'Sidon'],
                ['name_ar' => 'صور', 'name_en' => 'Tyre'],
                ['name_ar' => 'بعلبك', 'name_en' => 'Baalbek'],
                ['name_ar' => 'جبيل', 'name_en' => 'Byblos']
            ],
            // Morocco Cities
            'MA' => [
                ['name_ar' => 'الرباط', 'name_en' => 'Rabat'],
                ['name_ar' => 'الدار البيضاء', 'name_en' => 'Casablanca'],
                ['name_ar' => 'مراكش', 'name_en' => 'Marrakech'],
                ['name_ar' => 'فاس', 'name_en' => 'Fes'],
                ['name_ar' => 'طنجة', 'name_en' => 'Tangier'],
                ['name_ar' => 'أغادير', 'name_en' => 'Agadir'],
                ['name_ar' => 'مكناس', 'name_en' => 'Meknes']
            ],
            // Algeria Cities
            'DZ' => [
                ['name_ar' => 'الجزائر', 'name_en' => 'Algiers'],
                ['name_ar' => 'وهران', 'name_en' => 'Oran'],
                ['name_ar' => 'قسنطينة', 'name_en' => 'Constantine'],
                ['name_ar' => 'عنابة', 'name_en' => 'Annaba'],
                ['name_ar' => 'تلمسان', 'name_en' => 'Tlemcen']
            ],
            // Tunisia Cities
            'TN' => [
                ['name_ar' => 'تونس', 'name_en' => 'Tunis'],
                ['name_ar' => 'صفاقس', 'name_en' => 'Sfax'],
                ['name_ar' => 'سوسة', 'name_en' => 'Sousse'],
                ['name_ar' => 'القيروان', 'name_en' => 'Kairouan'],
                ['name_ar' => 'بنزرت', 'name_en' => 'Bizerte']
            ],
            // Turkey Cities
            'TR' => [
                ['name_ar' => 'إسطنبول', 'name_en' => 'Istanbul'],
                ['name_ar' => 'أنقرة', 'name_en' => 'Ankara'],
                ['name_ar' => 'إزمير', 'name_en' => 'Izmir'],
                ['name_ar' => 'بورصة', 'name_en' => 'Bursa'],
                ['name_ar' => 'أنطاليا', 'name_en' => 'Antalya']
            ],
            // Pakistan Cities
            'PK' => [
                ['name_ar' => 'إسلام أباد', 'name_en' => 'Islamabad'],
                ['name_ar' => 'كراتشي', 'name_en' => 'Karachi'],
                ['name_ar' => 'لاهور', 'name_en' => 'Lahore'],
                ['name_ar' => 'فيصل آباد', 'name_en' => 'Faisalabad'],
                ['name_ar' => 'راولبندي', 'name_en' => 'Rawalpindi']
            ],
            // Indonesia Cities
            'ID' => [
                ['name_ar' => 'جاكرتا', 'name_en' => 'Jakarta'],
                ['name_ar' => 'سورابايا', 'name_en' => 'Surabaya'],
                ['name_ar' => 'باندونغ', 'name_en' => 'Bandung'],
                ['name_ar' => 'ميدان', 'name_en' => 'Medan'],
                ['name_ar' => 'سيمارانغ', 'name_en' => 'Semarang']
            ],
            // Malaysia Cities
            'MY' => [
                ['name_ar' => 'كوالالمبور', 'name_en' => 'Kuala Lumpur'],
                ['name_ar' => 'جورج تاون', 'name_en' => 'George Town'],
                ['name_ar' => 'إيبوه', 'name_en' => 'Ipoh'],
                ['name_ar' => 'جوهور بارو', 'name_en' => 'Johor Bahru'],
                ['name_ar' => 'كوتا كينابالو', 'name_en' => 'Kota Kinabalu']
            ]
        ];

        foreach ($cities as $countryCode => $countryCities) {
            $country = Country::where('code', $countryCode)->first();
            
            if ($country) {
                foreach ($countryCities as $cityData) {
                    City::create([
                        'country_id' => $country->id,
                        'name_ar' => $cityData['name_ar'],
                        'name_en' => $cityData['name_en']
                    ]);
                }
            }
        }
    }
}