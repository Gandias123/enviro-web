<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models as Model;

class BookingExpiredCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookingExpired:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Running Cronjob Booking Expired';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $now = Carbon::now()->format('Y-m-d H:i:s');
        
        $booking = Model\Booking::where([
            'payment_status_id' => 1
        ])
        ->whereNotNull('expired_date')
        ->whereRaw('expired_date <= "'.$now.'"') 
        ->get();

        if(count($booking)==0)
        {
            return ;
        }

        // fungsi update
        foreach ($booking as $key => $value) {
            $booking_update =  Model\Booking::where('id', $value->id)->update(
                [
                    'booking_status_id' => 5,
                    'payment_status_id' => 5,
                ]
            );
            
            $b = Model\Booking::find($value->id);
            // $b->notify(new \App\Notifications\BookingNotification($b));

            $bd = Model\BookingDetail::where('booking_id',$b->id)->first();
            $venue = $bd->venue?->name;

            $data  = [
                'title'=>'Informasi Pemesanan',
                'message'=>'Pemesanan '.$b->inv_no.' '.$venue.' '.$b->bookingStatus?->booking_status,
                'link_id'=>$b->id, 
                'type'=> 'expired'
            ];

            $fcm = new \App\Helpers\FirebaseCloudMessaging();

            $msg = array(
                'title' => $data['title'],
                'body' => $data['message'],
            );
    
            $datafcm = array(
                'id' => $data['link_id'],
                'type' => $data['type'],
                'body' => $data['message'],
                'title' => $data['title'],
            );

            $token = Model\AccessToken::where([
                'user_id' => $b?->user_id,
                'revoked' => 0
            ])
            ->take(5)
            ->latest()
            ->get()
            ->pluck('device_id')
            ->toArray();

            $return = $fcm->send($msg, $datafcm, 'private-notif', $token);
        }

        echo "Booking Expired Cronjob Done ".now().PHP_EOL;
        // return Command::SUCCESS;
    }
}
