<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;


class SettingsController extends Controller
{
    public function __construct(
        private ImageService $imageService
    ) {}

    public function general()
    {
        $settings = Setting::pluck('value', 'key');

        return view('admin.settings.general', compact('settings'));
    }

    public function updateGeneral(Request $request)
    {
        // Checkbox-style settings are simply absent from the request when unchecked
        $request->merge([
            'offer_popup_active' => $request->has('offer_popup_active') ? 1 : 0,
        ]);

        foreach (
            $request->except([
                '_token',
                'site_logo',
                'site_favicon',
                'offer_popup_image',
            ]) as $key => $value
        ) {

            $group = 'general';

            // SMTP Fields
            if (str_starts_with($key, 'mail_')) {
                $group = 'smtp';
            }

            // SEO Fields
            if (in_array($key, [
                'meta_title',
                'meta_description',
                'meta_keywords',
                'meta_robots',
                'canonical_url',
                'google_analytics_id'
            ])) {
                $group = 'seo';
            }

            // Offer popup fields
            if (str_starts_with($key, 'offer_popup_')) {
                $group = 'offers';
            }

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'group' => $group,
                ]
            );
        }

        // Site Logo
        if ($request->hasFile('site_logo')) {

            $path = $this->imageService->store(
                $request->file('site_logo'),
                'settings'
            );

            Setting::updateOrCreate(
                ['key' => 'site_logo'],
                [
                    'value' => $path,
                    'group' => 'general',
                ]
            );
        }

        // Site Favicon
        if ($request->hasFile('site_favicon')) {

            $path = $this->imageService->store(
                $request->file('site_favicon'),
                'settings'
            );

            Setting::updateOrCreate(
                ['key' => 'site_favicon'],
                [
                    'value' => $path,
                    'group' => 'general',
                ]
            );
        }

        // Offer Popup Banner
        if ($request->hasFile('offer_popup_image')) {

            $path = $this->imageService->store(
                $request->file('offer_popup_image'),
                'settings/offers'
            );

            Setting::updateOrCreate(
                ['key' => 'offer_popup_image'],
                [
                    'value' => $path,
                    'group' => 'offers',
                ]
            );
        }

        return back()->with(
            'success',
            'Settings updated successfully.'
        );
    }




public function storageLink()
{
    try {

        if (!file_exists(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        return back()->with('success', 'Storage link created successfully.');

    } catch (\Exception $e) {

        return back()->with('error', $e->getMessage());
    }
}

public function offerBar()
    {
        $settings = Setting::pluck('value', 'key');
        $items = json_decode($settings['offer_bar_items'] ?? '[]', true) ?: [];

        return view('admin.settings.offer-bar', compact('settings', 'items'));
    }

    public function updateOfferBar(Request $request)
    {
        $texts = $request->input('text', []);
        $links = $request->input('link', []);
        $items = [];
        foreach ($texts as $i => $t) {
            $t = trim(strip_tags((string) $t));
            if ($t === '') continue;
            $items[] = ['text' => $t, 'link' => trim((string) ($links[$i] ?? ''))];
        }

        Setting::set('offer_bar_items', json_encode($items), 'offers');
        Setting::set('offer_bar_active', $request->has('offer_bar_active') ? 1 : 0, 'offers');
        Setting::set('offer_bar_speed', max(2, min(30, (int) $request->input('offer_bar_speed', 4))), 'offers');
        Setting::set('offer_bar_bg', preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $request->input('offer_bar_bg')) ? $request->input('offer_bar_bg') : '#000000', 'offers');
        Setting::set('offer_bar_color', preg_match('/^#[0-9a-fA-F]{3,8}$/', (string) $request->input('offer_bar_color')) ? $request->input('offer_bar_color') : '#ffffff', 'offers');

        return back()->with('success', 'Offer bar updated successfully.');
    }

    public function clearCache()
    {
        try {

            Artisan::call('optimize:clear');

            return back()->with(
                'success',
                'Application cache cleared successfully.'
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }


}