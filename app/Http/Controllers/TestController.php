<?php

namespace App\Http\Controllers;

use App\Http\Controllers\AppBaseController;
use Excel;
use App\Exports\InvoicesExport;
use App\Exports\F1721BpA1;
use App\Exports\ReportCabang;
use App\Helpers\Pph21;
use App\Helpers\Pph21v2;
use App\Helpers\Pph21Lib;
use App\Jobs\GrossupJob;
use Illuminate\Support\Str;
use App\Models as Model;
use Rap2hpoutre\FastExcel\FastExcel;
use DB;
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;

class TestController extends AppBaseController
{
    private $cols;
    public function __construct()
    {
        $this->cols =
            [
                'NIP',    'NPWP',    'MASA', 'BULAN',    'TAHUN',    'STATUS KAWIN',
                'PERSONAL GRADE', 'JOB GRADE', 'TJ KHUSUS', 'PENGURANG',    'UANG MAKAN',
                'LEMBUR',    'PERJADIN',    'LAIN-LAIN',    'BPJS',    'TJ 9',    'TJ 10',    'PREMI',    'THR',
                'BONUS',    'JASPROD',    'RAPEL',    'JHT', 'PPH 21'
            ];
    }

    public function index()
    {
        $booking = Model\Booking::find(1);
        $data = [
            'title' => 'test',
            'body' => 'test test',
            'message' => 'test test',
            'id' => 1,
        ];

        $fcm = new \App\Helpers\FirebaseCloudMessaging();
        $msg = array(
            'title' => $data['title'],
            'body' => $data['message'],
        );

        $datafcm = array(
            'id' => @$data['link_id'],
            'type' => @$data['type'],
            'body' => $data['message'],
            'title' => $data['title'],
        );


        $return = $fcm->send($msg, $datafcm, 'public-notif', ['fhnLjbmFSQGJK5hw1URFZr:APA91bHhJBI5epyG69ephcKq0uJpXTktdJn2xwiZfd8fV1kk0sswnPwgb37kEgUSPPRgsp_wQpAasNsKOEKwCQ2AiIr_bueLvW-uw0RCzXNyU6DB-e03Q6s39XHXjeDngaH8mLatD0ho']);
    }

    public function wa()
    {
        $wa  = new \App\Helpers\Whatsapp();

        $data =  $wa->send([
            'number' => '6282335588040',
            'message' => 'testweb'
        ]);

        dd($data);

        return [];
    }

    public function email()
    {
        return view('emails.bookingMail');
    }
}
