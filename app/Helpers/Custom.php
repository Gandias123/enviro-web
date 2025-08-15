<?php

namespace App\Helpers;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Setting;
use App\Models\SportCenter;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class Custom
{
    public static function cleanUpTime($time)
    {
        return Carbon::createFromFormat('H:i:s', $time)->format('H:i');
    }

    public static function rupiah($angka)
    {
        $hasil = number_format($angka, 0, ',', ',');
        return $hasil;
    }

    public static function percent($angka)
    {
        $hasil = number_format($angka, 1, '.', '.') . '%';
        return $hasil;
    }

    public static function idr($angka)
    {
        $hasil = 'Rp ' . number_format($angka, 0, ',', '.');
        return $hasil;
    }

    public static function footer()
    {
        $common = Setting::where('key', 'common')->first();
        $common = isset($common) ? unserialize($common->value) : '';
        $data['common'] = [
            'title' => $common['title'] ?? '',
            'address' => $common['address'] ?? '',
            'phone' => $common['phone'] ?? '',
            'email' => $common['email'] ?? '',
            'fb' => $common['fb'] ?? '',
            'twitter' => $common['twitter'] ?? '',
            'instagram' => $common['instagram'] ?? '',
            'description' => $common['description'] ?? '',
            'logo_footer' => $common['logo_footer'] ?? '',
        ];

        return $data;
    }

    public static function metatag()
    {
        $common = Setting::where('key', 'common')->first();
        $common = isset($common) ? unserialize($common->value) : '';
        $data['common'] = [
            'title' => $common['title'] ?? '',
            'address' => $common['address'] ?? '',
            'phone' => $common['phone'] ?? '',
            'email' => $common['email'] ?? '',
            'fb' => $common['fb'] ?? '',
            'twitter' => $common['twitter'] ?? '',
            'instagram' => $common['instagram'] ?? '',
            'description' => $common['description'] ?? '',
            'favicon' => $common['favicon'] ?? '',
        ];
        $meta_title = Setting::where('key', 'meta_title')->first();
        $meta_description = Setting::where('key', 'meta_description')->first();
        $meta_keyword = Setting::where('key', 'meta_keyword')->first();
        $fb_pixel_id = Setting::where('key', 'fb_pixel_id')->first();
        $google_tag_id = Setting::where('key', 'google_tag_id')->first();
        $logo = Setting::where('key', 'logo')->first();

        $data['meta_title'] = $meta_title->value ?? '';
        $data['meta_description'] = $meta_description->value ?? '';
        $data['meta_keyword'] = $meta_keyword->value ?? '';
        $data['fb_pixel_id'] = $fb_pixel_id->value ?? '';
        $data['google_tag_id'] = $google_tag_id->value ?? '';
        $data['logo'] = $logo->value ?? '';

        return $data;
    }

    public static function generateSitemap()
    {
        $sitemap = Sitemap::create();

        // Logic add url to sitemap
        $sport_center = SportCenter::where('status', 1)->get();

        $sitemap->add(url("/home/"), '2023-08-15T04:13:56+00:00');
        $sitemap->add(url("/sport-center/"), '2023-08-15T04:13:56+00:00');
        $sitemap->add(url("/contact/"), '2023-08-15T04:13:56+00:00');
        $sitemap->add(url("/about/"), '2023-08-15T04:13:56+00:00');
        $sitemap->add(url("/faq/"), '2023-08-15T04:13:56+00:00');
        $sitemap->add(url("/privacy-policy/"), '2023-08-15T04:13:56+00:00');
        $sitemap->add(url("/terms-and-condition/"), '2023-08-15T04:13:56+00:00');

        foreach ($sport_center as $key => $value) {
            $sitemap->add(url("/detail/{$value->slug}"), $value->updated_at);
        }
        $sitemap->writeToFile(public_path('sitemap.xml'));
    }
    public static function logo()
    {
        $user = auth()->user()->id;
        // $logo = Admin::leftJoin('sport_center', 'sport_center.id', 'admins.sc_id')->where('admins.id', $user)->first();

        return true;
    }
}
