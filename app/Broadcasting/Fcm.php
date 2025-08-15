<?php

namespace App\Broadcasting;
use Illuminate\Notifications\Notification;

class Fcm {

	public function send($notifiable, Notification $notification) {
		$message = $notification->toFcm($notifiable);

		// Send notification to the $notifiable instance...
	}

}