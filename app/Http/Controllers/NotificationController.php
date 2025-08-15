<?php

namespace App\Http\Controllers;

use Flash;
use Response;
use Illuminate\Http\Request;
use App\DataTables\NotificationDataTable;
use App\Http\Controllers\AppBaseController;
use App\Models\PaymentStatus;
use App\Repositories\NotificationRepository;
use App\Models\Admin;

class NotificationController extends AppBaseController
{
    /** @var NotificationRepository $notificationRepository*/
    private $notificationRepository;

    public function __construct(NotificationRepository $notificationRepo)
    {
        $this->notificationRepository = $notificationRepo;
    }

    /**
     * Display a listing of the Notification.
     *
     * @param NotificationDataTable $notificationDataTable
     *
     * @return Response
     */
    public function index(NotificationDataTable $notificationDataTable)
    {
        return $notificationDataTable->render('notifications.index');
    }

    /**
     * Show the form for creating a new Notification.
     *
     * @return Response
     */
    public function create()
    {
        return view('notifications.create');
    }

    /**
     * Store a newly created Notification in storage.
     *
     * @param CreateNotificationRequest $request
     *
     * @return Response
     */
    public function store(CreateNotificationRequest $request)
    {
        $input = $request->all();

        $notification = $this->notificationRepository->create($input);

        Flash::success('data Notification berhasil disimpan.');

        return redirect(route('notifications.index'));
    }

    /**
     * Display the specified Notification.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $notification = $this->notificationRepository->find($id);

        if (empty($notification)) {
            Flash::error('data Notification tidak ditemukan');

            return redirect(route('notifications.index'));
        }

        return view('notifications.show')->with('notification', $notification);
    }

    /**
     * Show the form for editing the specified Notification.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $notification = $this->notificationRepository->find($id);

        if (empty($notification)) {
            Flash::error('data Notification tidak ditemukan');

            return redirect(route('notifications.index'));
        }

        return view('notifications.edit')->with('notification', $notification);
    }

    /**
     * Update the specified Notification in storage.
     *
     * @param int $id
     * @param UpdateNotificationRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateNotificationRequest $request)
    {
        $notification = $this->notificationRepository->find($id);

        if (empty($notification)) {
            Flash::error('data Notification tidak ditemukan');

            return redirect(route('notifications.index'));
        }

        $notification = $this->notificationRepository->update($request->all(), $id);

        Flash::success('data Notification berhasil diedit.');

        return redirect(route('notifications.index'));
    }

    /**
     * Remove the specified Notification from storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $notification = $this->notificationRepository->find($id);

        if (empty($notification)) {
            Flash::error('data Notification tidak ditemukan');

            return $this->sendError('data Notification tidak ditemukan.');
        }

        $this->notificationRepository->delete($id);

        Flash::success('Notification deleted successfully.');

        return $this->sendSuccess('data Notification berhasil dihapus.');
    }

    function getData(Request $request)
    {
        $header = [];
        foreach ($request->menu as $key => $value) {
            $value = (object) $value;
            if (empty($value->sub_menu)) {
                $data = NotificationRepository::getDataItem(["menu" => $value->menu], null);
                $data_first = $data->first(); // ambil data teratas untuk kebutuhan url show all
                $header[] = (object) [
                    "menu_id" => "$value->menu-$value->sub_menu-$value->sub_menu_category-$value->sub_menu_category_status",
                    "menu_text" => $value->menu_text,
                    "count_total" => $data->count(),
                    "data" => $data,
                    "data_first" => $data_first,
                ];
            }
        }

        $payment_status = PaymentStatus::all()->pluck('id', 'payment_status');

        return $this->sendResponse([
            "header" => $header,
            "payment_status" => $payment_status
        ], 'Ajax Berhasil');
    }

    public function realtimeNotif(Request $request)
    {
        return view('realtime_notif.index');
    }

    public function updateDeviceToken(Request $request)
    {
        auth()->user()->web_token =  $request->token;

        auth()->user()->save();

        return response()->json(['Token successfully stored.']);
    }

    public function sendPushNotification(Request $request)
    {
        $msg = array(
            'title' => $request->title,
            'body' => $request->body,
        );

        $datafcm = array(
            'click_action' => 'https://enviro.xenopati.id',
            'title' => $request->title,
            'body' => $request->body,
        );

        $fcm = new \App\Helpers\FirebaseCloudMessaging();

        $token = User::whereNotNull('web_token')->pluck('web_token')
            ->toArray();
        $result = $fcm->send($msg, $datafcm, null, $token);

        return $result;
    }
}
