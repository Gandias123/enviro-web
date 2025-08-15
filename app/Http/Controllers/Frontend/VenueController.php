<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use App\Models\VenuePrice;
use App\Models\VenueGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AppBaseController;
use App\Models\BookingDetail;
use App\Models\Region;
use App\Models\Venue;

class VenueController extends AppBaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // get weekday now
        $date = Carbon::now();
        $dayOfWeekNumber = $date->format('N');
        if($dayOfWeekNumber == 7){
            $dayOfWeekNumber = '0';
        }
        $dateNow = $date->format('Y-m-d');

        $venues = Venue::select(
            'venue.id',
            'venue.venue_code',
            'venue.name',
            'venue.description',
            'sport_type.type',
            'sport_type.thumbnail',
            'region.id as city_id',
            'region.name as city_name',
            'sc_user_rate.rate',
            DB::raw('(SELECT MIN(price) FROM venue_price WHERE venue_price.venue_id = venue.id) as min_price')
        )
        ->leftJoin('sport_type', 'sport_type.id', 'venue.st_id')
        ->leftJoin('sport_center', 'sport_center.id', 'venue.sc_id')
        ->leftJoin('region', 'region.id', 'sport_center.city_id')
        ->leftJoin('sc_user_rate', 'sport_center.id', 'sc_user_rate.sc_id');

        // =========== filter =========== //
        if ($request->search != '') {
            $venues->where('venue.name','like','%'.$request->search.'%');
        }

        if ($request->city != '') {
            $venues->where('region.id',$request->city);
        }

        if (isset($request->sort)) {
            if ($request->sort == 'rating') {
                $venues->orderBy('sc_user_rate.rate','desc');
            }

            if ($request->sort == 'price') {
                $venues->orderBy('min_price','asc');
            }

            if ($request->sort == 'venue_name') {
                $venues->orderBy('venue.name','asc');
            }
        }
        // =========== end filter =========== //

        $venues = $venues->paginate(10);

        $modifiedVenues = $venues->map(function ($q) use ($dateNow, $dayOfWeekNumber) {
            // check booking in this day
            $booking = DB::table('booking_detail')
            ->select('venue_id','date')
            ->where('date', $dateNow)
            ->where('venue_id', $q->id)
            ->get();

            $venue_gallery = VenueGallery::where('venue_id',$q->id)->get();

            $min_price = VenuePrice::where('venue_id',$q->id)->orderBy('price','asc')->first();

            return [
                'id' => $q->id,
                'venue_code' => $q->venue_code,
                'city_name' => $q->city_name,
                'name' => $q->name,
                'price' => isset($min_price->price) ? $min_price->price : 0,
                'description' => $q->description,
                'type' => $q->type,
                'thumbnail' => $q->thumbnail,
                'booking' => $booking ?? null,
                'gallery' => $venue_gallery,
            ];
        });

        // Mengganti koleksi hasil query dengan hasil dari map
        $venues->setCollection($modifiedVenues);
        // dd($venues);

        // data filter
        $city = Region::where('level',1)->get();

        return view('frontend.venue.venue', compact('venues','city'));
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
        \DB::statement("SET SQL_MODE=''");

        // list date by param
        $dates = [];
        if (isset(request()->date_booking)) {
            $selectedDate = request()->date_booking;

            if ($selectedDate) {
                $startDate = Carbon::parse($selectedDate);
                for ($i = 0; $i < 7; $i++) {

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
                for ($i = 0; $i < 7; $i++) {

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
        // dd($dates);

        // get weekday now
        $date = Carbon::now();
        $dayOfWeekNumber = $date->format('N');
        if($dayOfWeekNumber == 7){
            $dayOfWeekNumber = '0';
        }
        $dateNow = $date->format('Y-m-d');

        $detail = DB::table('venue')
        ->select(
            'venue.id',
            'venue.venue_code',
            'venue.sc_id',
            'venue.st_id',
            'venue.name',
            'venue.description',
            'sport_center.sc_code',
            'sport_center.name as sc_name',
            'sport_center.address',
            'sport_center.phone',
            'sport_center.description as sc_description',
            'sport_center.logo',
            'sport_center.status',
            'province.name as province',
            'city.name as city',
            'district.name as district',
            'subdistrict.name as subdistrict',
            'sport_type.type',
        )
        ->leftJoin('sport_center', 'sport_center.id', 'venue.sc_id')
        ->leftJoin('sport_type', 'sport_type.id', 'venue.st_id')
        ->leftJoin('region as province', 'province.id', 'sport_center.province_id')
        ->leftJoin('region as city', 'city.id', 'sport_center.city_id')
        ->leftJoin('region as district', 'district.id', 'sport_center.district_id')
        ->leftJoin('region as subdistrict', 'subdistrict.id', 'sport_center.subdistrict_id')
        ->where('venue.id', $id)
        ->first();

        $facility = DB::table('sc_facility')
        ->select('facility.facility')
        ->leftJoin('facility', 'sc_facility.facility_id', 'facility.id')
        ->where('sc_facility.sc_id', $detail->sc_id)
        ->get();

        $venue_gallery = DB::table('venue_gallery')
        ->leftJoin('venue','venue.id','venue_gallery.venue_id')
        ->select('venue_gallery.id','venue_gallery.venue_id','venue_gallery.picture','venue_gallery.title','venue_gallery.mime', 'venue.name')
        ->where('venue_gallery.venue_id', $detail->id)
        ->get();

        $related = DB::table('venue')
        ->select('venue.id','venue.st_id','venue.name','venue.description')
        ->where('venue.st_id', $detail->st_id)
        ->get();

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

            // if (isset($customPrice)) {
            //     $price = $customPrice->price;
            // }else{
            //     $price = $venuePrice->price;
            // }

            $venue_gallery = VenueGallery::select('id','venue_id','picture','title','mime')
            ->where('venue_id', $q->id)
            ->get();

            return [
                'id' => $q->id,
                'name' => $q->name,
                'price' => '0',
                'gallery' => $venue_gallery,
            ];
        });

        return view('frontend.venue.venue-detail', compact('detail','facility','venue_gallery','related_venue', 'dates', 'selectedDate'));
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

    public function detailBooking(Request $request)
    {
        return true;
    }

    public function getSchedule(Request $request)
    {
        \DB::statement("SET SQL_MODE=''");
        $input = $request->all();

        $venue_price = VenuePrice::selectRaw("
            id,
            venue_id,
            weekday,
            time_begin,
            time_end,
            DATE_FORMAT(time_begin, '%H:%i') as time_begin_formatted,
            DATE_FORMAT(time_end, '%H:%i') as time_end_formatted,
            price
        ")
        ->where('venue_id',$input['venue_id'])
        ->where('weekday',$input['weekday'])
        ->get();

        // new query
        $result = DB::select("
        SELECT
            v.id,
            v.venue_id,
            v.time_begin,
            v.time_end,
            v.weekday,
            TIME_FORMAT(v.time_begin, '%H:%i') AS time_begin_formatted,
            TIME_FORMAT(v.time_end, '%H:%i') AS time_end_formatted,
            bd.date,
            bd.time_begin,
            bd.time_end,
            (CASE
                WHEN cp.time_begin = v.time_begin
                THEN cp.price
                ELSE v.price
            END) AS price,
            MAX(
                CASE
                    WHEN v.time_begin = bd.time_begin AND v.time_end = bd.time_end AND
                    (b.booking_status_id = 1 OR b.booking_status_id = 2 OR b.booking_status_id = 6)
                    THEN 'booked'
                    ELSE 'available'
                END
            ) AS status
        FROM
            venue_price v
        LEFT JOIN venue_custom_price AS cp ON
            cp.venue_id = v.venue_id AND cp.date = '".$request->date."' AND cp.time_begin = v.time_begin
        LEFT JOIN booking_detail bd ON
            v.venue_id = bd.venue_id AND bd.date = '".$request->date."'
        LEFT JOIN booking b ON bd.booking_id = b.id
        WHERE
            v.venue_id = '".$request->venue_id."' AND v.weekday = '".$request->weekday."'
        GROUP BY v.id, v.price, v.time_begin, v.time_end
        ORDER BY
            v.time_begin ASC;
        ");

        return response()->json($result);
    }
}
