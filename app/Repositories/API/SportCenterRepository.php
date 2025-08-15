<?php

namespace App\Repositories\API;

use App\Models\SportCenter;
use App\Models\VenueGallery;
use Illuminate\Http\Request;
use App\Models as Model;
use DB;
use Auth;

class SportCenterRepository
{

    public static function listVenue($param = [], $paginate = false)
    {
        # code...
        $price = '(select venue_price.price from venue_price 
        INNER JOIN venue on venue.id = venue_price.venue_id
        where venue.sc_id = sport_center.id order by venue_price.price Asc limit 1 ) as price';

        $fas = "(SELECT
        x.sc_id,
        GROUP_CONCAT( x.venue ) AS facility 
    FROM
        (
        SELECT
            v.sc_id,
            concat ( count( v.id ), 'x ', st.type ) AS venue 
        FROM
            venue v
            INNER JOIN sport_type st ON v.st_id = st.id 
        GROUP BY
            v.sc_id,
            st.id,
            st.type 
        ) AS x 
    GROUP BY
        x.sc_id ) as c";

        if (@$param['lat'] != "" && @$param['long'] != "") {
            $user_lat = @$param['lat'];
            $user_lng = @$param['long'];

    //     $price .=" , (
    //         6371 * acos (
    //         cos ( radians(".$user_lat.") )
    //         * cos( radians( latitude ) )
    //         * cos( radians( longitude ) - radians(".$user_lng.") )
    //         + sin ( radians(".$user_lat.") )
    //         * sin( radians( latitude ) )
    //       )
    //   ) AS distance";

      $price .=' , 
     ( 111.111 * DEGREES(
          ACOS(
              LEAST(
                  1.0,
                  COS(
                      RADIANS( '.$user_lat.' )) * COS(
                      RADIANS( latitude )) * COS(
                      RADIANS( '.$user_lng.' - longitude )) + SIN(
                      RADIANS( '.$user_lat.' )) * SIN(
                  RADIANS( latitude )))))) AS distance';
        }else{
            $price .=' ,0 as distance ';
        }

        $data = SportCenter::select(
            'sport_center.id',
            'name',
            'city_id',
            'c.facility',
            'longitude',
            'latitude',
            'status'
        )
            ->selectRaw($price)
            ->leftJoin(DB::raw($fas), 'c.sc_id', '=', 'sport_center.id')
            ->where('status', 1)
            ->orderBy('distance','ASC');
         
        if (@$param['user_id'] != "") {
            $data->join('sc_user_rate', function ($q) {
                $q->on('sc_user_rate.sc_id', '=', 'sport_center.id')
                    ->where('sc_user_rate.user_id', Auth::id());
            });
        }

        if (@$param['city_id'] != "") {
            $data = $data->where('sport_center.city_id', @$param['city_id']);
        }

        if (@$param['name'] != "") {
            $data = $data->where('sport_center.name', 'like', '%' . @$param['name'] . '%');
        }

        if (@$param['type_sc_id'] != "") {
            $data = $data->join('sc_sport_type','sc_sport_type.sc_id','=','sport_center.id')
                ->where('sc_sport_type.st_id', @$param['type_sc_id']);
        }

        $map = [];
        if ($paginate == false) {
            $result = $data
                ->get()
                ->map(function ($q) {
                    $vg = Model\Gallery::where('sc_id', $q->id)->first();

                    return [
                        'id' => $q->id,
                        'image' => @$vg?->picture_path ?? dummyImage(),
                        'title' => $q->name,
                        'location' => @$q->city?->name,
                        'price' => rupiah($q->price),
                        'facility' => $q->facility,
                        'distance' => round($q->distance,2)
                    ];
                });
            return $result;
        }

        $result = $data
            ->simplePaginate(20)
            ->through(function ($q) {
                $vg = Model\Gallery::where('sc_id', $q->id)->first();

                return [
                    'id' => $q->id,
                    'image' => @$vg?->picture_path ?? dummyImage(),
                    'title' => $q->name,
                    'location' => @$q->city?->name,
                    'price' => rupiah($q->price),
                    'facility' => $q->facility,
                    'distance' => round($q->distance,2)
                ];
            });
        return $result;
    }

    public static function venueNearest($param = []) 
    {
        $price = '(SELECT 
        venue_price.price 
        FROM venue_price 
        INNER JOIN venue on venue.id = venue_price.venue_id
        WHERE venue.sc_id = sport_center.id ORDER BY venue_price.price ASC limit 1 ) AS price';

        $fas = "(SELECT
        x.sc_id,
        GROUP_CONCAT( x.venue ) AS facility 
        FROM
            (
            SELECT
                v.sc_id,
                concat ( count( v.id ), 'x ', st.type ) AS venue 
            FROM
                venue v
                INNER JOIN sport_type st ON v.st_id = st.id 
            GROUP BY
                v.sc_id,
                st.id,
                st.type 
            ) AS x 
        GROUP BY
            x.sc_id ) as c";

        /*
        * replace 6371000 with 6371 for kilometer and 3956 for miles
        */
        
        // $haversine = "(6371 * acos(cos(radians($param['latitude'])) 
        //              * cos(radians(model.latitude)) 
        //              * cos(radians(model.longitude) 
        //              - radians($param['longitude'])) 
        //              + sin(radians($param['latitude'])) 
        //              * sin(radians(model.latitude))))";

        $data = SportCenter::select(
            'sport_center.id',
            'name',
            'city_id',
            'c.facility',
            'longitude',
            'latitude',
            'status'
        )
        ->selectRaw($price)
        ->selectRaw('
        111.111 * DEGREES(
            ACOS(
                LEAST(
                    1.0,
                    COS(
                        RADIANS( -7.3216339 )) * COS(
                        RADIANS( latitude )) * COS(
                        RADIANS( 112.7612313 - longitude )) + SIN(
                        RADIANS( -7.3216339 )) * SIN(
                    RADIANS( latitude ))))) AS distance')
        ->leftJoin(DB::raw($fas), 'c.sc_id', '=', 'sport_center.id')
        ->where('status', 1)
        ->having("distance", "<", 10.0)
        ->orderBy("distance");

        $result = $data
        ->simplePaginate(3)
        ->through(function ($q) {
            $vg = Model\Gallery::where('sc_id', $q->id)->first();

            $distanceInKm = number_format($q->distance, 2);

            return [
                'id' => $q->id,
                'image' => @$vg?->picture_path ?? dummyImage(),
                'title' => $q->name,
                'location' => @$q->city?->name,
                'price' => rupiah($q->price),
                'facility' => $q->facility,
                'latitude' => $q->latitude,
                'longitude' => $q->longitude,
                'distance' => $distanceInKm . ' km'
            ];
        });
        return $result;
    }
}
