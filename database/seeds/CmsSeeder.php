<?php

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\SiteStat;
use App\Models\Testimonial;
use App\Models\VisaCountry;

class CmsSeeder extends Seeder
{
    public function run()
    {
        SiteSetting::setValue('contact', config('rateb_contact'));

        SiteSetting::setValue('about', [
            'title' => 'شركة الراتب للسياحة والسفر',
            'subtitle' => 'شريكك الموثوق في السفر والسياحة',
            'intro1' => 'إحدى الشركات التي تتميز بطاقم عمل عالي الخبرة، فخبرتنا بمجال السياحة والسفر تتجاوز 15 عاماً. نعمل تحت شعار (أنت اختار).',
            'intro2' => 'نقدم مئات البرامج أسبوعياً لأكثر من 50 دولة حول العالم، مع خيار الاختيار للمسافر في المدة والتاريخ وطريقة الرحلة.',
            'mission' => 'تقديم أفضل قيمة لعملائنا مع الابتكار والمرونة.',
            'vision' => 'أن نكون الشركة الرائدة في خدمات السفر بالمنطقة.',
            'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80',
            'badge' => '+15 سنة خبرة',
            'values' => ['الإخلاص', 'النزاهة', 'الجودة', 'المسؤولية'],
        ]);

        SiteSetting::setValue('home_about', [
            'label' => 'تعرف علينا',
            'title' => 'من نحن؟',
            'subtitle' => 'شركة الراتب للسياحة والسفر',
            'intro1' => 'إحدى الشركات التي تتميز بطاقم عمل عالي الخبرة، فخبرتنا بمجال السياحة والسفر تتجاوز 15 عاماً. نعمل تحت شعار (أنت اختار) ونقدم مئات البرامج لأكثر من 50 دولة.',
            'intro2' => 'هدفنا خلق ذكريات ورحلات لا تُنسى، وتكريس كل جهودنا لتقديم أفضل الخدمات بأسعار تنافسية.',
            'mission' => 'تقديم أفضل قيمة لعملائنا مع مرونة واختيار يناسب الجميع.',
            'vision' => 'أن نكون الشركة الرائدة في تقديم خدمات السفر بالمنطقة.',
            'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=800&q=80',
            'badge' => '+15 سنة خبرة',
        ]);

        SiteSetting::setValue('corporate', [
            'label' => 'للشركات والمؤسسات',
            'title' => 'حلول سفر متكاملة للشركات',
            'description' => 'خدمات سفر متخصصة تشمل إدارة رحلات العمل، حجز قاعات المؤتمرات، وتنظيم الفعاليات التجارية.',
            'features' => [
                'أسعار تنافسية خاصة للشركات',
                'مدير حساب مخصص',
                'دعم على مدار الساعة',
                'مرونة في الحجز والإلغاء',
            ],
            'button_text' => 'تواصل مع قسم الشركات',
        ]);

        SiteSetting::setValue('contact_page', [
            'address' => 'سلفيت',
            'address_url' => 'https://www.google.com/maps/place/%D8%B3%D9%84%D9%81%D9%8A%D8%AA',
            'hours' => 'السبت - الخميس: 9 ص - 11 م | الجمعة: 4 م - 11 م',
            'section_title' => 'تواصل معنا',
            'section_subtitle' => 'فريقنا جاهز للإجابة على استفساراتكم ومساعدتكم في تخطيط رحلتكم القادمة',
        ]);

        SiteSetting::setValue('offers_page', [
            'title' => 'العروض الحصرية',
            'subtitle' => 'باقات مختارة بأسعار مميزة لفترة محدودة',
            'highlights' => [
                ['icon' => 'fas fa-percent', 'title' => 'خصومات حصرية', 'text' => 'أسعار لا تُجد في أي مكان آخر'],
                ['icon' => 'fas fa-clock', 'title' => 'لفترة محدودة', 'text' => 'عروض موسمية متجددة'],
                ['icon' => 'fas fa-gem', 'title' => 'جودة مضمونة', 'text' => 'نفس معايير الخدمة المتميزة'],
                ['icon' => 'fas fa-headset', 'title' => 'دعم مباشر', 'text' => 'استشارة مجانية عبر واتساب'],
            ],
        ]);

        SiteSetting::setValue('stats_header', [
            'label' => 'رحلات ناجحة +20,000',
            'title' => 'أرقامنا تتحدث عن نجاحنا',
            'description' => 'نفخر بثقة عملائنا وإنجازاتنا المتميزة في قطاع السياحة والسفر',
        ]);

        SiteSetting::setValue('testimonials_header', [
            'label' => 'آراء العملاء',
            'title' => 'ماذا يقول عملاؤنا',
            'description' => 'أكثر من 15,000 عميل سعيد يثقون بنا',
        ]);

        if (HeroSlide::count() === 0) {
            $slides = [
                ['title' => 'جزر المالديف', 'subtitle' => 'جنة استوائية على الأرض', 'description' => 'استمتع بالمياه الفيروزية الصافية والفيلات فوق الماء في أجمل جزر العالم.', 'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?w=1600&q=80', 'badge' => 'خبرة أكثر من 15 عاماً في السياحة والسفر', 'sort_order' => 1],
                ['title' => 'باريس', 'subtitle' => 'مدينة الأنوار', 'description' => 'اكتشف سحر باريس من برج إiffel إلى متحف اللوvre في رحلة لا تُنسى.', 'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=1600&q=80', 'badge' => null, 'sort_order' => 2],
                ['title' => 'اسطنبول', 'subtitle' => 'حيث يلتقي الشرق بالغرب', 'description' => 'استكشف التاريخ العريق والأسواق الشعبية والمأكولات التركية الأصيلة.', 'image' => 'https://images.unsplash.com/photo-1524231757912-21f4fe3a7200?w=1600&q=80', 'badge' => null, 'sort_order' => 3],
            ];
            foreach ($slides as $slide) {
                HeroSlide::create($slide + ['is_active' => true]);
            }
        }

        if (SiteStat::count() === 0) {
            $homeStats = [
                ['section' => 'home', 'number' => '15000', 'label' => 'عميل سعيد', 'sublabel' => 'خلال العام الماضي', 'sort_order' => 1],
                ['section' => 'home', 'number' => '8500', 'label' => 'تذكرة طيران', 'sublabel' => 'تم حجزها بنجاح', 'sort_order' => 2],
                ['section' => 'home', 'number' => '12000', 'label' => 'ليلة فندقية', 'sublabel' => 'حجوزات مؤكدة', 'sort_order' => 3],
                ['section' => 'home', 'number' => '15', 'label' => 'سنة خبرة', 'sublabel' => 'في مجال السياحة', 'sort_order' => 4],
            ];
            $aboutStats = [
                ['section' => 'about', 'number' => '50+', 'label' => 'دولة', 'sublabel' => null, 'sort_order' => 1],
                ['section' => 'about', 'number' => '400+', 'label' => 'برنامج سياحي', 'sublabel' => null, 'sort_order' => 2],
                ['section' => 'about', 'number' => '15K+', 'label' => 'عميل سعيد', 'sublabel' => null, 'sort_order' => 3],
                ['section' => 'about', 'number' => '15+', 'label' => 'سنة خبرة', 'sublabel' => null, 'sort_order' => 4],
            ];
            $corpStats = [
                ['section' => 'corporate', 'number' => '+100', 'label' => 'شركة شريكة', 'sublabel' => null, 'sort_order' => 1],
                ['section' => 'corporate', 'number' => '+5000', 'label' => 'موظف مسافر', 'sublabel' => null, 'sort_order' => 2],
                ['section' => 'corporate', 'number' => '+50', 'label' => 'وجهة عمل', 'sublabel' => null, 'sort_order' => 3],
                ['section' => 'corporate', 'number' => '24/7', 'label' => 'دعم متواصل', 'sublabel' => null, 'sort_order' => 4],
            ];
            foreach (array_merge($homeStats, $aboutStats, $corpStats) as $stat) {
                SiteStat::create($stat + ['is_active' => true]);
            }
        }

        if (Testimonial::count() === 0) {
            $items = [
                ['name' => 'أحمد الشمري', 'role' => 'رجل أعمال', 'content' => 'تجربة رائعة! حجزت رحلة عائلية إلى تركيا وكل شيء كان مثالياً. فريق محترف وخدمة ممتازة.', 'avatar_letter' => 'أ', 'sort_order' => 1],
                ['name' => 'سارة العتيبي', 'role' => 'ربة منزل', 'content' => 'أفضل وكالة سفر تعاملت معها. الأسعار منافسة والبرامج متنوعة. أنصح الجميع بالتعامل معهم.', 'avatar_letter' => 'س', 'sort_order' => 2],
                ['name' => 'محمد وزوجته', 'role' => 'عروسان', 'content' => 'رحلة شهر العسل إلى المالديف كانت حلمنا وأصبحت حقيقة بفضل الراتب للسياحة. شكراً لكم!', 'avatar_letter' => 'م', 'sort_order' => 3],
            ];
            foreach ($items as $item) {
                Testimonial::create($item + ['rating' => 5, 'is_active' => true]);
            }
        }

        if (VisaCountry::count() === 0) {
            foreach (config('rateb_visas', []) as $i => $country) {
                VisaCountry::create([
                    'name' => $country['name'],
                    'type' => $country['type'],
                    'days' => $country['days'],
                    'flag' => $country['flag'],
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        }

        if (Service::count() === 0) {
            $homeServices = ['flights', 'visas', 'hotels', 'packages', 'corporate', 'honeymoon'];
            foreach (config('rateb_services', []) as $slug => $data) {
                Service::create([
                    'slug' => $data['slug'] ?? $slug,
                    'nav_group' => $data['nav_group'] ?? 'other',
                    'title' => $data['title'],
                    'short' => $data['short'] ?? null,
                    'icon' => $data['icon'] ?? null,
                    'image' => $data['image'] ?? null,
                    'badge' => $data['badge'] ?? null,
                    'hero' => $data['hero'] ?? null,
                    'intro' => $data['intro'] ?? null,
                    'features' => $data['features'] ?? [],
                    'steps' => $data['steps'] ?? [],
                    'faqs' => $data['faqs'] ?? [],
                    'cta' => $data['cta'] ?? null,
                    'whatsapp' => $data['whatsapp'] ?? null,
                    'packages_category' => $data['packages_category'] ?? null,
                    'packages_trip_type' => $data['packages_trip_type'] ?? null,
                    'link_packages' => !empty($data['link_packages']),
                    'show_on_home' => in_array($slug, $homeServices, true),
                    'sort_order' => array_search($slug, array_keys(config('rateb_services')), true) + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
