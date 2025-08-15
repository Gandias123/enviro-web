<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\SampleDataController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});*/


Route::get('list-province', 'RegionController@getProvice');
Route::get('list-city', 'RegionController@getCity');

Route::get('get-rating-{id}', 'VanueController@getRating');

Route::post('register', 'AuthController@register');
Route::post('login', 'AuthController@login');
Route::post('auth-sso', 'AuthSsoController@auth');

Route::post('otp-register', 'AuthController@otp');
Route::post('otp-new', 'AuthController@otpRequest');


Route::post('forgot', 'AuthController@forgot');
Route::post('forgot/verify', 'AuthController@forgotVerify');
Route::post('forgot/change-password', 'AuthController@changePassword');

Route::get('email/verify/{id}', 'VerificationApiController@verify')
    ->name('verificationapi.verify');

Route::get('email/resend', 'VerificationApiController@resend')
    ->name('verificationapi.resend');

Route::group(['middleware' => 'auth:api'], function () {

    Route::post('logout', 'AuthController@logout');

    Route::get('home', 'HomeController@index');
    Route::get('list-type-vanue', 'VenueController@listType');

    Route::get('list-user-type', 'VenueController@listUserType');

    Route::get('sc-list', 'VenueController@index');
    Route::get('sc-detail-{id}', 'VenueController@detail');
    Route::get('sc-bookmark-list', 'VenueController@bookmarkList');
    Route::post('sc-bookmark-save', 'VenueController@bookmarkSave');
    Route::post('sc-bookmark-delete', 'VenueController@bookmarkDelete');

    Route::post('sc-user-rate', 'VenueController@userRateSave');
    Route::get('sc-user-rate-detail-{id}', 'VenueController@userRateDetail');
    Route::get('sc-user-rate-list', 'VenueController@userRateList');
    Route::get('sc-rating', 'VenueController@getRating');

    Route::get('booking-schedule', 'BookingController@listSchedule');
    Route::post('booking-save', 'BookingController@bookingSave');
    Route::get('booking-list', 'BookingController@index');
    Route::get('booking-detail-{id}', 'BookingController@detail');

    Route::get('booking-invoice-{id}', 'BookingController@invDetail');
    Route::post('invoice-upload', 'BookingController@invUpload');

    Route::get('notification-list', 'NotificationController@index');
    Route::get('notification-detail-{id}', 'NotificationController@detail');

    Route::get('profile', 'ProfileController@profile');
    Route::get('sosmed', 'ProfileController@sosmed');
    Route::post('profile-password', 'ProfileController@password');
    Route::post('profile-update', 'ProfileController@update');
    Route::post('update-default-sc', 'ProfileController@update_default_sc');
    Route::post('contact-form', 'ProfileController@sendContactUs');
    Route::get('history-contact-form', 'ProfileController@listContactForm');

    Route::post('acc-remove', 'ProfileController@remove');

    Route::get('sc-voucher-list', 'ScVoucherController@all_voucher');
    Route::post('sc-voucher', 'ScVoucherController@get_voucher');
    Route::post('apply-voucher', 'ScVoucherController@apply_voucher');

    Route::get('bank/{id}', 'BankController@bank');
});

Route::get('bookings/download-invoice/{id}', [App\Http\Controllers\BookingController::class, 'downloadInvoice']);
