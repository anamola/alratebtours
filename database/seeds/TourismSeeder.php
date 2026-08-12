<?php

use App\Models\PackageCategory;
use App\Models\TourPackage;
use App\Models\TripType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourismSeeder extends Seeder
{
    public function run()
    {
        $tripTypes = [
            ['name_ar' => 'سوق بروحك', 'name_en' => 'Free Market', 'slug' => 'free-market', 'icon' => 'fa-shopping-bag', 'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=600&q=80', 'sort_order' => 1],
            ['name_ar' => 'رحلة بحرية', 'name_en' => 'Cruise', 'slug' => 'cruise', 'icon' => 'fa-ship', 'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600&q=80', 'sort_order' => 2],
            ['name_ar' => 'سائق خاص', 'name_en' => 'Private Driver', 'slug' => 'private-driver', 'icon' => 'fa-car', 'image' => 'https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?w=600&q=80', 'sort_order' => 3],
            ['name_ar' => 'رحلات مع الطيران', 'name_en' => 'Flights Included', 'slug' => 'with-flight', 'icon' => 'fa-plane', 'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=600&q=80', 'sort_order' => 4],
            ['name_ar' => 'رحلة جماعية', 'name_en' => 'Group Tour', 'slug' => 'group-tour', 'icon' => 'fa-users', 'image' => 'https://images.unsplash.com/photo-1527631686630-7a0b4b692b5d?w=600&q=80', 'sort_order' => 5],
        ];

        foreach ($tripTypes as $type) {
            TripType::updateOrCreate(['slug' => $type['slug']], $type);
        }

        $categories = [
            ['name_ar' => 'عروض تشمل الطيران', 'slug' => 'flights-included', 'trip_count' => 103, 'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=800&q=80', 'sort_order' => 1],
            ['name_ar' => 'أوروبا: سوق بروحك', 'slug' => 'europe-free', 'trip_count' => 23, 'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?w=800&q=80', 'sort_order' => 2],
            ['name_ar' => 'أوروبا: مع مرشد', 'slug' => 'europe-guide', 'trip_count' => 40, 'image' => 'https://images.unsplash.com/photo-1555992336-fb0d29498b13?w=800&q=80', 'sort_order' => 3],
            ['name_ar' => 'أوروبا: سائق خاص', 'slug' => 'europe-driver', 'trip_count' => 18, 'image' => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?w=800&q=80', 'sort_order' => 4],
            ['name_ar' => 'رحلات بحرية كروز', 'slug' => 'cruise-europe', 'trip_count' => 12, 'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80', 'sort_order' => 5],
            ['name_ar' => 'عروض شرق آسيا', 'slug' => 'east-asia', 'trip_count' => 23, 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800&q=80', 'sort_order' => 6],
            ['name_ar' => 'روسيا & كازخستان', 'slug' => 'russia-kazakhstan', 'trip_count' => 8, 'image' => 'https://images.unsplash.com/photo-1513326738677-b964603b136d?w=800&q=80', 'sort_order' => 7],
            ['name_ar' => 'إيطاليا سويسرا فرنسا', 'slug' => 'italy-swiss-france', 'trip_count' => 15, 'image' => 'https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?w=800&q=80', 'sort_order' => 8],
            ['name_ar' => 'بولندا & التشيك', 'slug' => 'poland-czech', 'trip_count' => 11, 'image' => 'https://images.unsplash.com/photo-1519677100203-a0e668c92439?w=800&q=80', 'sort_order' => 9],
            ['name_ar' => 'عروض تركيا', 'slug' => 'turkey', 'trip_count' => 12, 'image' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?w=800&q=80', 'sort_order' => 10],
            ['name_ar' => 'عروض شهر عسل VIP', 'slug' => 'honeymoon', 'trip_count' => 12, 'image' => 'https://images.unsplash.com/photo-1518568814500-bf213fbf0a90?w=800&q=80', 'sort_order' => 11],
            ['name_ar' => 'اسكتلندا بريطانيا', 'slug' => 'uk-scotland', 'trip_count' => 6, 'image' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad?w=800&q=80', 'sort_order' => 12],
            ['name_ar' => 'إسبانيا والبرتغال', 'slug' => 'spain-portugal', 'trip_count' => 12, 'image' => 'https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=800&q=80', 'sort_order' => 13],
            ['name_ar' => 'النرويج & اسكندنافيا', 'slug' => 'norway-scandinavia', 'trip_count' => 12, 'image' => 'https://images.unsplash.com/photo-1516900557547-930ad7fe9347?w=800&q=80', 'sort_order' => 14],
            ['name_ar' => 'جورجيا & أذربيجان', 'slug' => 'georgia-azerbaijan', 'trip_count' => 7, 'image' => 'https://images.unsplash.com/photo-1565008576549-57569a49371d?w=800&q=80', 'sort_order' => 15],
            ['name_ar' => 'باريس ديزني لاند', 'slug' => 'disneyland', 'trip_count' => 11, 'image' => 'https://images.unsplash.com/photo-1515488764276-beab760543c5?w=800&q=80', 'sort_order' => 16],
            ['name_ar' => 'البوسنة وألبانيا', 'slug' => 'bosnia-albania', 'trip_count' => 10, 'image' => 'https://images.unsplash.com/photo-1555990793-da9585a68504?w=800&q=80', 'sort_order' => 17],
            ['name_ar' => 'اليابان كوريا الصين', 'slug' => 'japan-korea-china', 'trip_count' => 17, 'image' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=800&q=80', 'sort_order' => 18],
            ['name_ar' => 'عروض أمريكا & المكسيك', 'slug' => 'america-mexico', 'trip_count' => 4, 'image' => 'https://images.unsplash.com/photo-1485738420319-29637646d4dc?w=800&q=80', 'sort_order' => 19],
            ['name_ar' => 'أوروبا: مرشد عربي', 'slug' => 'europe-arab-guide', 'trip_count' => 16, 'image' => 'https://images.unsplash.com/photo-1476514525535-07fb3b4fccaf?w=800&q=80', 'sort_order' => 20],
        ];

        foreach ($categories as $cat) {
            PackageCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        $withFlight = TripType::where('slug', 'with-flight')->first();
        $packages = [
            ['category' => 'flights-included', 'title_ar' => 'باريس 5 أيام | طيران + فندق', 'country' => 'فرنسا', 'days' => 5, 'price' => 4999, 'flight' => true],
            ['category' => 'turkey', 'title_ar' => 'اسطنبول 4 أيام | عروض خاصة', 'country' => 'تركيا', 'days' => 4, 'price' => 2499, 'flight' => true],
            ['category' => 'italy-swiss-france', 'title_ar' => 'روما وميلانو 7 أيام', 'country' => 'إيطاليا', 'days' => 7, 'price' => 6999, 'flight' => true],
            ['category' => 'east-asia', 'title_ar' => 'ماليزيا وسنغافورة 8 أيام', 'country' => 'ماليزيا', 'days' => 8, 'price' => 5499, 'flight' => true],
            ['category' => 'honeymoon', 'title_ar' => 'مالdives شهر عسل فاخر', 'country' => 'المالديف', 'days' => 6, 'price' => 12999, 'flight' => true],
            ['category' => 'disneyland', 'title_ar' => 'باريس ديزني 5 أيام للعائلات', 'country' => 'فرنسا', 'days' => 5, 'price' => 5999, 'flight' => true],
            ['category' => 'georgia-azerbaijan', 'title_ar' => 'جورجيا 5 أيام | طبيعة وثقافة', 'country' => 'جورجيا', 'days' => 5, 'price' => 3299, 'flight' => true],
            ['category' => 'europe-guide', 'title_ar' => 'أوروبا 10 أيام مع مرشد عربي', 'country' => 'أوروبا', 'days' => 10, 'price' => 8999, 'flight' => true],
        ];

        foreach ($packages as $i => $pkg) {
            $category = PackageCategory::where('slug', $pkg['category'])->first();
            if (!$category) {
                continue;
            }

            TourPackage::updateOrCreate(
                ['slug' => Str::slug($pkg['title_ar'], '-')],
                [
                    'category_id' => $category->id,
                    'trip_type_id' => $withFlight ? $withFlight->id : null,
                    'title_ar' => $pkg['title_ar'],
                    'title_en' => $pkg['title_ar'],
                    'description_ar' => 'باقة سياحية مميزة من الراتب للسياحة تشمل أفضل الوجهات والخدمات. تواصل معنا للحصول على تفاصيل البرنامج الكامل والأسعار المحدثة.',
                    'image' => $category->image,
                    'country' => $pkg['country'],
                    'duration_days' => $pkg['days'],
                    'price_from' => $pkg['price'],
                    'includes_flight' => $pkg['flight'],
                    'is_featured' => true,
                    'sort_order' => $i + 1,
                ]
            );
        }
    }
}
