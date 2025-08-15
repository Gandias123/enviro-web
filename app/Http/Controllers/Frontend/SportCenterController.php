<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use App\Models\Venue;
use App\Models\Region;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\VenuePrice;
use App\Models\SportCenter;
use App\Models\VenueGallery;
use Illuminate\Http\Request;
use App\Models\SportCenterType;
use Illuminate\Support\Facades\DB;
use App\Repositories\VenueRepository;
use App\Http\Controllers\AppBaseController;
use App\Repositories\SportCenterRepository;

class SportCenterController extends AppBaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $param = [];

        // get weekday now
        $date = Carbon::now();
        $dayOfWeekNumber = $date->format('N');
        if($dayOfWeekNumber == 7){
            $dayOfWeekNumber = '0';
        }
        $dateNow = $date->format('Y-m-d');

        // =========== filter =========== //
        if ($request->search != '') {
            $param['filter_by_name'] = $request->search;
        }

        if ($request->city != '') {
            $param['filter_by_city'] = $request->city;
        }

        if (isset($request->sort)) {

            if ($request->sort == 'price') {
                $param['sort_by_price_asc'] = 'venue_price.price';
            }

            if ($request->sort == 'venue_name') {
                $param['sort_by_name_asc'] = 'sport_center.name';
            }
        }
        // =========== end filter =========== //

        $sport_center = SportCenterRepository::getData($param);

        $sport_center = $sport_center->groupBy('sport_center.id')->paginate(10);

        $modifiedSc = $sport_center->map(function ($q) use ($dateNow, $dayOfWeekNumber) {
            // check booking in this day
            $booking = DB::table('booking_detail')
            ->select('venue_id','date')
            ->where('date', $dateNow)
            ->where('venue_id', $q->id)
            ->get();

            $sc_gallery = Gallery::where('sc_id',$q->id)->get();

            $min_price = VenuePrice::leftJoin('venue','venue.id','venue_price.venue_id')
            ->where('venue.sc_id',$q->id)
            ->orderBy('venue_price.price','asc')
            ->first();

            $avg_rate = DB::select("SELECT FORMAT(ROUND(AVG(rate), 1), 2) AS average_rating
            FROM sc_user_rate WHERE sc_id = '".$q->id."'");

            return [
                'id' => $q->id,
                'slug' => $q->slug,
                'venue_code' => $q->venue_code,
                'city_name' => $q->city_name,
                'name' => $q->name,
                'price' => isset($min_price->price) ? $min_price->price : '',
                'description' => $q->description,
                'type' => $q->type,
                'thumbnail' => $q->thumbnail,
                'booking' => $booking ?? null,
                'gallery' => $sc_gallery,
                'avg_rate' => $avg_rate[0]->average_rating ?? ''
            ];
        });

        if ($request->sort == 'rating') {
            $sortByRate = $modifiedSc->sortByDesc('avg_rate');
            $modifiedSc = $sortByRate;
        }

        // Mengganti koleksi hasil query dengan hasil dari map
        $sport_center->setCollection($modifiedSc);

        // data filter
        $city = Region::where('level',1)->get();

        $banner = Setting::where('key','banner-app')->get();

        return view('frontend.venue.venue', compact('sport_center','city','banner'));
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
    public function show($slug)
    {
        \DB::statement("SET SQL_MODE=''");

        $param = [];

        // list date by param
        $dates = [];
        if (isset(request()->date_booking)) {
            $selectedDate = request()->date_booking;

            if ($selectedDate) {
                $startDate = Carbon::parse($selectedDate);
                for ($i = 0; $i < 14; $i++) {

                    $weekdayNumber = $startDate->format('N');
                    if ($weekdayNumber == 7) {
                        $weekdayNumber = "0";
                    }

                    $dates[] = [
                        'day' => $startDate->isoFormat('ddd'),
                        'date' => $startDate->toDateString(),
                        'formatted_date' => $startDate->isoFormat('D MMM'),
                        'weekday' => $weekdayNumber
                    ];
                    $startDate->addDay();
                }
            }
        }else{
            $selectedDate = date(now());

            if ($selectedDate) {
                $startDate = Carbon::parse($selectedDate);
                for ($i = 0; $i < 14; $i++) {

                    $weekdayNumber = $startDate->format('N');
                    if ($weekdayNumber == 7) {
                        $weekdayNumber = "0";
                    }

                    $dates[] = [
                        'day' => $startDate->isoFormat('ddd'),
                        'date' => $startDate->toDateString(),
                        'formatted_date' => $startDate->isoFormat('D MMM'),
                        'weekday' => $weekdayNumber
                    ];
                    $startDate->addDay();
                }
            }
        }

        // get weekday now
        $date = Carbon::now();
        $dayOfWeekNumber = $date->format('N');
        if($dayOfWeekNumber == 7){
            $dayOfWeekNumber = '0';
        }
        $dateNow = $date->format('Y-m-d');

        $detail = SportCenter::where('slug', $slug)->firstOrFail();
        if (empty($detail)) {
            return view('frontend.404');
        }

        $venue_list = $detail->venue;
        $venue_ids = $venue_list->pluck('id')->unique();

        $facility = DB::table('sc_facility')
        ->select('facility.facility', 'facility.thumbnail')
        ->leftJoin('facility', 'sc_facility.facility_id', 'facility.id')
        ->where('sc_facility.sc_id', $detail->id)
        ->get();

        $sc_gallery = Gallery::where('sc_id',$detail->id)->get();

        $venue_gallery = VenueGallery::leftJoin('venue', 'venue.id', 'venue_gallery.venue_id')
        ->select('venue_gallery.*','venue.sc_id', 'venue.name')
        ->whereIn('venue_id',$venue_ids)
        ->get();

        $related = DB::table('venue')
        ->select('venue.id','venue.st_id','venue.name','venue.description')
        ->where('venue.st_id', $detail->st_id)
        ->get();

        $related = SportCenterType::leftJoin('sport_center','sc_sport_type.sc_id','sport_center.id')
        ->leftJoin('sport_type','sc_sport_type.st_id','sport_type.id')
        ->select(
            'sport_center.id',
            'sport_center.name',
            'sport_center.slug',
            'sc_sport_type.sc_id',
            'sport_type.type'
        )
        ->whereIn('sc_sport_type.st_id', $detail->types->pluck('id'))
        ->whereNotNull('sport_center.id')
        ->groupBy('sport_center.id')
        ->take(5)->get();

        $related_venue = $related->map(function ($q) use ($dayOfWeekNumber, $dateNow) {
            // get price this day
            $customPrice = DB::table('venue_custom_price')
            ->select('venue_id','date','time_begin','time_end','price')
            ->where('venue_id',$q->id)
            ->where('date', $dateNow)
            ->orderBy('price', 'asc')
            ->first();

            $venuePrice = DB::table('venue_price')
            ->select(
                'id',
                'venue_id',
                'weekday',
                'price'
            )
            ->where('venue_id', $q->id)
            ->where('weekday', $dayOfWeekNumber)
            ->orderBy('price','asc')
            ->groupBy('id', 'price')
            ->first();

            if (isset($customPrice)) {
                $price = $customPrice->price;
            }else{
                $price = $venuePrice->price ?? 0;
            }

            $venue_gallery = VenueGallery::select('id','venue_id','picture','title','mime')
            ->where('venue_id', $q->id)
            ->first();

            return [
                'id' => $q->id,
                'slug' => $q->slug,
                'name' => $q->name,
                'price' => $price,
                'gallery' => $venue_gallery,
            ];
        });

        $common = Setting::where('key','common')->first();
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
            'url_playstore' => $common['url_playstore'] ?? '',
            'url_appstore' => $common['url_appstore'] ?? '',
            'deep_link' => $common['deep_link'] ?? '',
        ];

        return view('frontend.venue.venue-detail', compact('detail','facility','sc_gallery','related_venue', 'dates', 'selectedDate', 'venue_gallery', 'venue_list', 'common'));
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
}
