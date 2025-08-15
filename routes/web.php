<?php

use App\Http\Controllers\Account\SettingsController;
use App\Http\Controllers\Auth\SocialiteLoginController;
use App\Http\Controllers\Documentation\ReferencesController;
use App\Http\Controllers\Logs\AuditLogsController;
use App\Http\Controllers\Logs\SystemLogsController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

if (env('APP_ENV') != 'local') {
    URL::forceScheme('https');
}


Route::post('/send-web-notification', [App\Http\Controllers\NotificationController::class, 'sendPushNotification'])->name('send.web-notification');
Route::get('/realtime-notif', [App\Http\Controllers\NotificationController::class, 'realtimeNotif'])->name('realtime-notif');

Route::get('webview', [App\Http\Controllers\API\ProfileController::class, 'web'])
    ->name('webview');

Route::get('user-guide-mobile', [App\Http\Controllers\UserGuideController::class, 'showGuide']);

require __DIR__ . '/auth.php';

Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index']);
Route::get('/sitemap.xml', [App\Http\Controllers\Frontend\HomeController::class, 'sitemap']);

Route::get('/home', [App\Http\Controllers\Frontend\HomeController::class, 'index']);
Route::get('sport-center', [App\Http\Controllers\Frontend\SportCenterController::class, 'index'])->name('sport-center');

Route::get('detail/{slug}', [App\Http\Controllers\Frontend\SportCenterController::class, 'show'])->name('sport-center-detail');

Route::get('venue/getSchedule', [App\Http\Controllers\Frontend\VenueController::class, 'getSchedule'])->name('getSchedule');

Route::get('contact', [App\Http\Controllers\Frontend\HomeController::class, 'contact'])->name('contact');

Route::get('about', [App\Http\Controllers\Frontend\HomeController::class, 'about'])->name('about');
Route::get('services/{id}', [App\Http\Controllers\Frontend\HomeController::class, 'services'])->name('services');
Route::get('faq', [App\Http\Controllers\Frontend\HomeController::class, 'faq'])->name('faq');

Route::get('privacy-policy', [App\Http\Controllers\Frontend\HomeController::class, 'privacy_policy'])->name('privacy_policy');
Route::get('terms-and-condition', [App\Http\Controllers\Frontend\HomeController::class, 'terms_condition'])->name('terms_condition');

// dropdown alamat
Route::get('users/location/{type}/{id}', [App\Http\Controllers\UsersController::class, 'location']);

Route::get('email_admin/verify/{id}', [App\Http\Controllers\AdminController::class, 'verify'])->name('email_verify');

Route::middleware('auth:web')->group(function () {

    Route::get('/get/voucher/{sc_voucher:id}', [App\Http\Controllers\ScVoucherController::class, 'get_voucher']);
    Route::get('/get/vouchers/{user_type}/{date}', [App\Http\Controllers\ScVoucherController::class, 'get_voucher_all']);
    Route::get('/get/user_type/{id}', [App\Http\Controllers\UserTypeController::class, 'get_user_type']);
    Route::get('/get/booking_details/{id}', [App\Http\Controllers\BookingDetailController::class, 'get_booking_detail']);
    Route::get('/get/bank/{bank:id}', [App\Http\Controllers\BookingDetailController::class, 'get_bank_detail']);

    Route::resource('userGuides', App\Http\Controllers\UserGuideController::class);

    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
        ->middleware('auth')
        ->name('logout');

    Route::post('/store-token', [App\Http\Controllers\NotificationController::class, 'updateDeviceToken'])->name('store.token');

    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);


    Route::prefix('admins')->group(function () {
        Route::get('/{role}', [App\Http\Controllers\AdminController::class, 'index'])->name('admins.index');
        Route::get('{role}/create', [App\Http\Controllers\AdminController::class, 'create']);
        Route::get('/{id}/edit/{role}', [App\Http\Controllers\AdminController::class, 'edit'])->name('admins.edit');
        Route::get('{role}/show', [App\Http\Controllers\AdminController::class, 'show']);
        Route::get('destroy', [App\Http\Controllers\AdminController::class, 'destroy'])->name('admins.destroy');
    });

    Route::resource('admins', App\Http\Controllers\AdminController::class)->except('admins');

    Route::post('bookings/validate', [App\Http\Controllers\BookingController::class, 'validateBooking'])->name('bookings.validate');
    Route::get('bookings/download-invoice/{id}', [App\Http\Controllers\BookingController::class, 'downloadInvoice']);
    Route::get('getPrice', [App\Http\Controllers\BookingController::class, 'getPrice'])->name('bookings.getPrice');
    Route::get('applyVoucher', [App\Http\Controllers\BookingController::class, 'applyVoucher'])->name('bookings.applyVoucher');
    Route::resource('bookings', App\Http\Controllers\BookingController::class);


    Route::resource('bookingDetails', App\Http\Controllers\BookingDetailController::class);
    Route::resource('bookingStatuses', App\Http\Controllers\BookingStatusController::class);


    Route::resource('facilities', App\Http\Controllers\FacilityController::class);


    Route::resource('holidays', App\Http\Controllers\HolidayController::class);


    Route::resource('paymentMethods', App\Http\Controllers\PaymentMethodController::class);


    Route::resource('paymentStatuses', App\Http\Controllers\PaymentStatusController::class);


    Route::resource('permissions', App\Http\Controllers\PermissionsController::class);


    Route::post('regions/import', [App\Http\Controllers\RegionController::class, 'import']);
    Route::get('regions/templateProvince', [App\Http\Controllers\RegionController::class, 'export']);
    Route::get('regions/{id}/edit', [App\Http\Controllers\RegionController::class, 'edit'])->name('regions.edit');
    Route::resource('regions', App\Http\Controllers\RegionController::class);


    Route::resource('galleries', App\Http\Controllers\GalleryController::class);

    Route::prefix('settings')->group(function () {
        Route::get('common', [App\Http\Controllers\SettingController::class, 'common']);
        Route::get('meta', [App\Http\Controllers\SettingController::class, 'meta']);
        Route::get('privacy-policy', [App\Http\Controllers\SettingController::class, 'privacyPolicy'])->name('privacyPolicy');
        Route::get('tos', [App\Http\Controllers\SettingController::class, 'tos'])->name('tos');

        Route::post('store_meta', [App\Http\Controllers\SettingController::class, 'store_meta'])->name('settings.store_meta');
        Route::post('store_privacy', [App\Http\Controllers\SettingController::class, 'store_privacy'])->name('settings.store_privacy');
        Route::post('store_tos', [App\Http\Controllers\SettingController::class, 'store_tos'])->name('settings.store_tos');
    });
    Route::resource('settings', App\Http\Controllers\SettingController::class);


    Route::get('sport-centers/barcode', [App\Http\Controllers\SportCenterController::class, 'barcode']);
    Route::post('sport-centers/generateBarcode', [App\Http\Controllers\SportCenterController::class, 'generateBarcode']);
    Route::get('sport-centers/download-barcode/{id}', [App\Http\Controllers\SportCenterController::class, 'downloadBarcode']);
    Route::get('sport-centers', [App\Http\Controllers\SportCenterController::class, 'show_sport_center']);
    Route::resource('sportCenters', App\Http\Controllers\SportCenterController::class);


    Route::resource('sportTypes', App\Http\Controllers\SportTypeController::class);


    Route::resource('userInfos', App\Http\Controllers\UserInfosController::class);


    Route::resource('userSportTypes', App\Http\Controllers\UserSportTypeController::class);


    Route::get('users/user_type/{id}', [App\Http\Controllers\UsersController::class, 'user_type']);
    Route::resource('users', App\Http\Controllers\UsersController::class);


    Route::post('venues/generateSchedule', [App\Http\Controllers\VenueController::class, 'generateSchedule'])->name('generateSchedule');
    Route::post('venues/changePrice', [App\Http\Controllers\VenueController::class, 'changePrice'])->name('changePrice');
    Route::post('venues/store', [App\Http\Controllers\VenueController::class, 'store']);
    Route::get('st_sport_type/{id}', [App\Http\Controllers\VenueController::class, 'selectSt']);
    Route::resource('venues', App\Http\Controllers\VenueController::class);


    Route::get('delete-custom-price/{id}', [App\Http\Controllers\VenueCustomPriceController::class, 'destroy'])->name('delete-custom-price');
    Route::resource('venueCustomPrices', App\Http\Controllers\VenueCustomPriceController::class);


    Route::resource('venueGalleries', App\Http\Controllers\VenueGalleryController::class);


    Route::resource('venuePrices', App\Http\Controllers\VenuePriceController::class);

    Route::resource('banners', App\Http\Controllers\BannerController::class);

    Route::resource('roles', App\Http\Controllers\RoleController::class);

    Route::resource('banks', App\Http\Controllers\BankController::class);

    Route::get('userRates.edit', [App\Http\Controllers\UserRateController::class, 'index']);

    Route::resource('userRates', App\Http\Controllers\UserRateController::class);

    Route::resource('notifications', App\Http\Controllers\NotificationController::class);
    Route::get('notification-get-data', [App\Http\Controllers\NotificationController::class, 'getData'])->name('notification.getData');

    Route::resource('contactForms', App\Http\Controllers\ContactFormController::class);

    Route::resource('userTypes', App\Http\Controllers\UserTypeController::class);

    Route::resource('scUserTypes', App\Http\Controllers\ScUserTypeController::class);

    Route::resource('scVouchers', App\Http\Controllers\ScVoucherController::class);

    // laporan superadmin
    Route::prefix('reports')->group(function () {
        Route::get('customer', [App\Http\Controllers\ReportController::class, 'reportCustomer'])->name('reportCustomer');

        Route::get('sport-center', [App\Http\Controllers\ReportController::class, 'reportSportCenter'])->name('reportSportCenter');

        Route::get('order', [App\Http\Controllers\ReportController::class, 'recapOrder'])->name('recapOrder');
        Route::get('venue_use', [App\Http\Controllers\ReportController::class, 'venueUse'])->name('venueUse');
    });

    // export
    Route::get('export-pemesanan/', [App\Http\Controllers\ReportController::class, 'exportOrder'])->name('exportOrder');
    Route::get('export-venue-use/', [App\Http\Controllers\ReportController::class, 'exportVenueUse'])->name('exportVenueUse');

    Route::get('export-transaction/', [App\Http\Controllers\ReportController::class, 'exportTransactionSc'])->name('exportTransactionSc');

    Route::get('export-customer/', [App\Http\Controllers\ReportController::class, 'exportCustomer'])->name('exportCustomer');

    Route::get('export-sc/', [App\Http\Controllers\ReportController::class, 'exportSportCenter'])->name('exportSportCenter');

    Route::get('export-venue/', [App\Http\Controllers\VenueController::class, 'exportVenue'])->name('exportVenue');

    Route::get('reports/income', [App\Http\Controllers\ReportController::class, 'income'])->name('income');

    Route::get('reports/exportIncome', [App\Http\Controllers\ReportController::class, 'exportIncome'])->name('exportIncome');

    Route::resource('reports', App\Http\Controllers\ReportController::class);

    // init datatable
    Route::get('/init-datatable-role', [App\Http\Controllers\RoleController::class, 'initDatatableRole']);

    Route::get('/init-datatable-customer', [App\Http\Controllers\ReportController::class, 'initDatatableCustomer']);

    Route::get('/init-ref-datatable-member', [App\Http\Controllers\BookingController::class, 'initRefDatatableMember']);

    Route::get('/init-datatable-sport-center', [App\Http\Controllers\SportCenterController::class, 'initRefDatatableSportCenter']);

    Route::get('/init-datatable-income', [App\Http\Controllers\ReportController::class, 'initRefDatatableIncome']);

    Route::get('/init-datatable-report-order', [App\Http\Controllers\ReportController::class, 'initReportOrder']);
    Route::get('/init-datatable-venue-use', [App\Http\Controllers\ReportController::class, 'initReportVenueUse']);

    Route::resource('userrate', App\Http\Controllers\UserRateController::class);

    Route::get('rate', [App\Http\Controllers\UserRateController::class, 'userrate']);

    Route::get('sc', [App\Http\Controllers\UserRateController::class, 'data']);

    // Route::get('/users', 'UserRateController@index')->name('user_rate.index');
    // Route::get('/users/{user}', 'UserRateController@edit')->name('user_rate.edit');

});


Route::get('test', [App\Http\Controllers\TestController::class, 'index']);
Route::get('test/wa', [App\Http\Controllers\TestController::class, 'wa']);
Route::get('test/email', [App\Http\Controllers\TestController::class, 'email']);

Route::get('testing', function () {
    throw new Exception('My first GlitchTip error!');
});
