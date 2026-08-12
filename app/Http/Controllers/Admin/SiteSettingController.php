<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresUploadedImages;
use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    use StoresUploadedImages;

    public function contact()
    {
        return view('admin.pages.settings.contact', [
            'contact' => SiteSetting::getValue('contact', config('rateb_contact')),
            'contactPage' => SiteSetting::getValue('contact_page', []),
        ]);
    }

    public function updateContact(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:50',
            'phone_tel' => 'required|string|max:50',
            'whatsapp' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'address' => 'nullable|string|max:255',
            'address_url' => 'nullable|string|max:500',
            'hours' => 'nullable|string|max:255',
        ]);

        SiteSetting::setValue('contact', [
            'phone' => $data['phone'],
            'phone_tel' => $data['phone_tel'],
            'whatsapp' => $data['whatsapp'],
            'email' => $data['email'],
        ]);

        SiteSetting::setValue('contact_page', [
            'address' => $data['address'] ?? '',
            'address_url' => $data['address_url'] ?? '',
            'hours' => $data['hours'] ?? '',
            'section_title' => $request->input('section_title', 'تواصل معنا'),
            'section_subtitle' => $request->input('section_subtitle', ''),
        ]);

        return back()->with('success', 'تم حفظ بيانات التواصل بنجاح');
    }

    public function about()
    {
        return view('admin.pages.settings.about', [
            'about' => SiteSetting::getValue('about', []),
            'homeAbout' => SiteSetting::getValue('home_about', []),
        ]);
    }

    public function updateAbout(Request $request)
    {
        $about = $request->validate([
            'about_title' => 'required|string|max:255',
            'about_subtitle' => 'nullable|string|max:255',
            'about_intro1' => 'nullable|string',
            'about_intro2' => 'nullable|string',
            'about_mission' => 'nullable|string',
            'about_vision' => 'nullable|string',
            'about_image' => 'nullable|string|max:500',
            'about_badge' => 'nullable|string|max:100',
        ]);

        $image = $about['about_image'];
        if ($request->hasFile('about_image_file')) {
            $image = $this->storeImage($request->file('about_image_file'), 'settings');
        }

        SiteSetting::setValue('about', [
            'title' => $about['about_title'],
            'subtitle' => $about['about_subtitle'] ?? '',
            'intro1' => $about['about_intro1'] ?? '',
            'intro2' => $about['about_intro2'] ?? '',
            'mission' => $about['about_mission'] ?? '',
            'vision' => $about['about_vision'] ?? '',
            'image' => $image,
            'badge' => $about['about_badge'] ?? '',
            'values' => $this->linesToArray($request->input('about_values')),
        ]);

        $homeImage = $request->input('home_about_image');
        if ($request->hasFile('home_about_image_file')) {
            $homeImage = $this->storeImage($request->file('home_about_image_file'), 'settings');
        }

        SiteSetting::setValue('home_about', [
            'label' => $request->input('home_about_label', ''),
            'title' => $request->input('home_about_title', ''),
            'subtitle' => $request->input('home_about_subtitle', ''),
            'intro1' => $request->input('home_about_intro1', ''),
            'intro2' => $request->input('home_about_intro2', ''),
            'mission' => $request->input('home_about_mission', ''),
            'vision' => $request->input('home_about_vision', ''),
            'image' => $homeImage,
            'badge' => $request->input('home_about_badge', ''),
        ]);

        return back()->with('success', 'تم حفظ صفحة من نحن بنجاح');
    }

    public function sections()
    {
        return view('admin.pages.settings.sections', [
            'corporate' => SiteSetting::getValue('corporate', []),
            'statsHeader' => SiteSetting::getValue('stats_header', []),
            'testimonialsHeader' => SiteSetting::getValue('testimonials_header', []),
            'offersPage' => SiteSetting::getValue('offers_page', []),
        ]);
    }

    public function updateSections(Request $request)
    {
        SiteSetting::setValue('corporate', [
            'label' => $request->input('corporate_label', ''),
            'title' => $request->input('corporate_title', ''),
            'description' => $request->input('corporate_description', ''),
            'features' => $this->linesToArray($request->input('corporate_features')),
            'button_text' => $request->input('corporate_button', ''),
        ]);

        SiteSetting::setValue('stats_header', [
            'label' => $request->input('stats_label', ''),
            'title' => $request->input('stats_title', ''),
            'description' => $request->input('stats_description', ''),
        ]);

        SiteSetting::setValue('testimonials_header', [
            'label' => $request->input('testimonials_label', ''),
            'title' => $request->input('testimonials_title', ''),
            'description' => $request->input('testimonials_description', ''),
        ]);

        SiteSetting::setValue('offers_page', [
            'title' => $request->input('offers_title', ''),
            'subtitle' => $request->input('offers_subtitle', ''),
            'highlights' => [
                [
                    'icon' => $request->input('offers_icon_1', 'fas fa-percent'),
                    'title' => $request->input('offers_h1_title', ''),
                    'text' => $request->input('offers_h1_text', ''),
                ],
                [
                    'icon' => $request->input('offers_icon_2', 'fas fa-clock'),
                    'title' => $request->input('offers_h2_title', ''),
                    'text' => $request->input('offers_h2_text', ''),
                ],
                [
                    'icon' => $request->input('offers_icon_3', 'fas fa-gem'),
                    'title' => $request->input('offers_h3_title', ''),
                    'text' => $request->input('offers_h3_text', ''),
                ],
                [
                    'icon' => $request->input('offers_icon_4', 'fas fa-headset'),
                    'title' => $request->input('offers_h4_title', ''),
                    'text' => $request->input('offers_h4_text', ''),
                ],
            ],
        ]);

        return back()->with('success', 'تم حفظ أقسام الموقع بنجاح');
    }

    private function linesToArray(?string $text): array
    {
        if (!$text) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }
}
