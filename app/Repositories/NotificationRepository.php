<?php

namespace App\Repositories;

use App\Models\Booking;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Repositories\BaseRepository;

/**
 * Class NotificationRepository
 * @package App\Repositories
 * @version August 24, 2023, 9:37 am WIB
*/

class NotificationRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        
    ];

    /**
     * Return searchable fields
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model
     **/
    public function model()
    {
        return Notification::class;
    }

    // mengambil detail data item apa saja yang akan dimunculkan di tab notification header
    public static function getDataItem($param = [], $request = null) 
    {
        $data = collect([]);

        if (@$param["menu"] == "booking") {
            $data = Booking::select('booking.id', 
            'users.first_name',
            'inv_no', 
            'total_bill', 
            'booking_status.booking_status', 
            'payment_status.payment_status', 
            'booking_detail.date as booking_detail_date', 
            'booking_detail.time_begin', 
            'booking_detail.time_end', 
            'venue.name as venue_name')
            ->join('users', 'booking.user_id', '=', 'users.id')
            ->selectRaw("DATE_FORMAT(booking.created_at,'%d/%m/%Y') AS notification_date")
            ->leftjoin('booking_detail', 'booking_detail.booking_id', '=', 'booking.id')
            ->leftJoin('booking_status', 'booking.booking_status_id', '=', 'booking_status.id')
            ->leftJoin('payment_method', 'booking.payment_method_id', '=', 'payment_method.id')
            ->leftJoin('payment_status', 'booking.payment_status_id', '=', 'payment_status.id')
            ->leftjoin('venue', 'booking_detail.venue_id', '=', 'venue.id')
            ->leftJoin('sport_center', 'venue.sc_id', '=', 'sport_center.id')
            ->orderBy('booking.created_at', 'desc')
            ->take(5)->get();

            foreach ($data as $key => $value) {
                $value->notification_url = url("bookings/".$value->id);
                $value->notification_type = "Booking";
                $value->url_show_all = url('bookings');
            }
        }

        foreach ($data as $key => $value) {
            if (!empty(@$value->notification_date)) {
                $value->notification_date_ymd = Carbon::createFromFormat('d/m/Y', @$value->notification_date)->format("Y-m-d");
            } else {
                $value->notification_date = "-";
                $value->notification_date_ymd = "-";
            }
        }
        $result = $data->sortByDesc('notification_date_ymd');

        return $result->values();
    }
}
