<?php

namespace App\Http\Controllers\Frontend;

use DB;
use Carbon\Carbon;
use App\Models\Venue;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\VenuePrice;
use App\Models\VenueGallery;
use Illuminate\Http\Request;
use App\Repositories\VenueRepository;
use App\Http\Controllers\AppBaseController;
use App\Models\SportCenter;
use App\Repositories\SportCenterRepository;

class HomeController extends AppBaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        DB::statement("SET SQL_MODE=''");

        return view('frontend.home');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function contact()
    {
        $data['phone'] = Setting::where('key', 'phone')->first();
        $data['wa'] = Setting::where('key', 'wa')->first();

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
            'visi_misi' => $common['visi_misi'] ?? '',
        ];

        return view('frontend.contact', $data);
    }

    public function about()
    {
        $data['about'] = Setting::where('key', 'about')->first();
        $data['visi'] = Setting::where('key', 'visi')->first();
        $data['misi'] = Setting::where('key', 'misi')->first();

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
            'visi_misi' => $common['visi_misi'] ?? '',
        ];

        $banner = Setting::where('key', 'banner-app')->first();
        $data['banner'] = isset($banner) ? $banner->value : null;

        return view('frontend.about', $data);
    }

    public function services($id)
    {
        $services = Setting::find($id);

        if (empty($services)) {
            return view('frontend.home');
        }

        $unserize = unserialize($services->value);

        $data['title'] = $unserize['title'] ?? null;
        $data['image'] = $unserize['image'] ?? null;
        $data['content'] = $unserize['content'] ?? null;
        $data['description'] = isset($unserize['content']) ? strip_tags(substr($unserize['content'], 0, 200)) : null;

        return view('frontend.services', $data);
    }

    public function faq()
    {
        $data = Setting::where('key', 'faq')->firstOrFail();

        // $result = $data->map(function ($q) {
        //     $value_unserialize = unserialize($q->value);

        //     return [
        //         'id' => $q->id,
        //         'key' => $q->key,
        //         'value' => $q->value,
        //         'question' => $value_unserialize['question'],
        //         'answer' => $value_unserialize['answer']
        //     ];
        // });
        $result = $data;

        $data_banner = Setting::where('key', 'banner-app')->first();
        $banner = isset($data_banner) ? $data_banner->value : null;

        $common = Setting::where('key', 'common')->first();
        $common = isset($common) ? unserialize($common->value) : '';
        $common = [
            'title' => $common['title'] ?? '',
            'address' => $common['address'] ?? '',
            'phone' => $common['phone'] ?? '',
            'email' => $common['email'] ?? '',
            'fb' => $common['fb'] ?? '',
            'twitter' => $common['twitter'] ?? '',
            'instagram' => $common['instagram'] ?? '',
            'description' => $common['description'] ?? '',
            'visi_misi' => $common['visi_misi'] ?? '',
        ];

        return view('frontend.faq', compact('result', 'banner', 'common'));
    }

    public function privacy_policy()
    {
        $data['privacy_policy'] = Setting::where('key', 'kebijakan-privasi')->first();
        $data['tos'] = Setting::where('key', 'syarat-dan-ketentuan')->first();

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
            'visi_misi' => $common['visi_misi'] ?? '',
        ];

        return view('frontend.privacy_policy', $data);
    }

    public function terms_condition()
    {
        $data['privacy_policy'] = Setting::where('key', 'kebijakan-privasi')->first();
        $data['tos'] = Setting::where('key', 'syarat-dan-ketentuan')->first();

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
            'visi_misi' => $common['visi_misi'] ?? '',
        ];

        return view('frontend.privacy_policy', $data);
    }

    public function sitemap(Request $request)
    {
        $sport_center = SportCenter::where('status', 1)->get();

        $output = view('frontend.sitemap', compact('sport_center'))->render();

        return response($output)->header('Content-Type', 'text/xml');
    }
}
