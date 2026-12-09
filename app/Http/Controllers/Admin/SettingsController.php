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
        $reelProducts = \App\Models\Product::active()
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'sale_price']);

        return view('admin.settings.general', compact('settings', 'reelProducts'));
    }

    public function updateGeneral(Request $request)
    {
        // Checkbox-style settings are simply absent from the request when unchecked
        $request->merge([
            'offer_popup_active' => $request->has('offer_popup_active') ? 1 : 0,
            'mid_ad_open_new_tab' => $request->has('mid_ad_open_new_tab') ? 1 : 0,
        ]);

        $reelExclude = [];
        for ($rIdx = 1; $rIdx <= 7; $rIdx++) {
            $reelExclude[] = "instagram_reel_video_{$rIdx}";
            $reelExclude[] = "remove_instagram_reel_video_{$rIdx}";
        }

        foreach (
            $request->except(array_merge([
                '_token',
                'site_logo',
                'site_favicon',
                'offer_popup_image',
                'mid_ad_desktop_image',
                'mid_ad_mobile_image',
                'remove_mid_ad_desktop_image',
                'remove_mid_ad_mobile_image',
            ], $reelExclude)) as $key => $value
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

        // Mid-Page Ads Banner (Desktop & Mobile)
        foreach (['mid_ad_desktop_image', 'mid_ad_mobile_image'] as $adField) {
            if ($request->boolean("remove_{$adField}")) {
                $existingAd = Setting::where('key', $adField)->value('value');
                if ($existingAd && \Illuminate\Support\Facades\Storage::disk('public')->exists($existingAd)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($existingAd);
                }
                Setting::updateOrCreate(['key' => $adField], ['value' => '', 'group' => 'general']);
            }
            if ($request->hasFile($adField)) {
                $request->validate([
                    $adField => 'image|max:5120',
                ]);
                $adPath = $this->imageService->store($request->file($adField), 'settings/ads');
                Setting::updateOrCreate(
                    ['key' => $adField],
                    ['value' => $adPath, 'group' => 'general']
                );
            }
        }

        // Instagram Reel MP4 Video Uploads (1-7)
        for ($rIdx = 1; $rIdx <= 7; $rIdx++) {
            $field = "instagram_reel_video_{$rIdx}";
            $removeField = "remove_instagram_reel_video_{$rIdx}";

            if ($request->boolean($removeField)) {
                $existing = Setting::where('key', $field)->value('value');
                if ($existing && \Illuminate\Support\Facades\Storage::disk('public')->exists($existing)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($existing);
                }
                Setting::updateOrCreate(['key' => $field], ['value' => '', 'group' => 'general']);
            }

            if ($request->hasFile($field)) {
                $request->validate([
                    $field => 'file|mimes:mp4,webm,mov,m4v|max:10240',
                ]);
                $existing = Setting::where('key', $field)->value('value');
                if ($existing && \Illuminate\Support\Facades\Storage::disk('public')->exists($existing)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($existing);
                }
                $videoPath = $request->file($field)->store('reels', 'public');
                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $videoPath, 'group' => 'general']
                );
            }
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