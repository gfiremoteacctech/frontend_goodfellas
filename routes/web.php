<?php

use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DetailOrderController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\PointRewardController;
use App\Http\Controllers\VipRoomController;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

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

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [MenuController::class, 'index'])->name('home');
Route::get('/All-Menu', [MenuController::class, 'allmenu'])->name('all');
Route::get('/menu/sub/{slug}',[MenuController::class, 'submenu'])->name('submenu');
Route::get('/menu/kat/{slug}', [MenuController::class,'kat']);
Route::get('/menu-detail/{nama}',[MenuController::class,'detail_menu']);
Route::get('/register', [RegisterController::class, 'regis']);
Route::post('/register',[RegisterController::class, 'store'])->name('create.user');
Route::get('/about', [AboutController::class,'about'])->name('about');
Route::get('contact-us',[ContactUsController::class, 'contactUs'])->name('contact');
Route::post('/send-message',[ContactUsController::class, 'postMessage'])->name('post.message');
Route::get('/menu/non-member', [MenuController::class , 'menuNonMember'])->name('menu.non-member');
Route::get('/menu/search', [MenuController::class,'searchMenu'])->name('search.menu');
Route::get('/point-reward', [PointRewardController::class, 'index'])->name('point-reward');
Route::get('/Detail-Gift/{slug}', [PointRewardController::class, 'detailGift'])->name('detail-gift');
Route::get('/QR-Vocher/{id}', [AuthController::class, 'qrVocher'])->name('QR');
Route::post('/claim-vocher', [PointRewardController::class, 'claimVocher'])->name('claim');
//room vip
Route::get('vip-room',[VipRoomController::class,'vipRoom'])->name('vip');
Route::get('vip-room/{slug}',[VipRoomController::class,'booking'])->name('booking-room');
Route::post('request-booking/{slug}',[VipRoomController::class,'requestBooking'])->name('booking-request');
Route::post('/cek-jam',[VipRoomController::class,'CekjamKosong'])->name('cek.jam');
Route::get('/menu/booking-room', [MenuController::class , 'menuRoomOrder'])->name('menu.booking-room');
//auth
Route::get('Login',[LoginController::class,'login'])->name('login');
Route::post('proses-login',[LoginController::class,'prosesLogin'])->name('Login-proses');
Route::post('request-otp',[LoginController::class,'OTPreq'])->name('otp.req');
Route::post('Reset-password',[LoginController::class,'UpdatePassOTP'])->name('update.password');
Route::post('proses-login',[LoginController::class,'prosesLogin'])->name('Login-proses');
Route::get('registrasi',[RegisterController::class,'regis'])->name('registrasi');
Route::post('/regist/post',[RegisterController::class,'store'])->name('post.regis');
Route::post('/logout',[LoginController::class,'logout'])->name('logout');

// google
Route::get('/auth/redirect', [LoginController::class, 'redirectToProvider']);
Route::get('/auth/callback', [LoginController::class, 'handleProviderCallback']);

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/Login');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');



Route::group(['middleware' => ['loginCek']], function () {
    Route::get('/Dashboard-profile', [AuthController::class,'dashboardUser'])->name('profile');
    Route::post('/profile-update/{id}', [AuthController::class,'updateProfile'])->name('profile.update');
    Route::get('/Notification', [AuthController::class,'notif_user'])->name('notif');
    Route::post('/status-update/{id}',[AuthController::class, 'updateSatatusNotif'])->name('update-status');
    Route::post('/status-update',[AuthController::class, 'updateMasStatus'])->name('update-statusMasal');
    Route::get('/detail-order/{idx}',[AuthController::class, 'detailOrder'])->name('Detail-order');

});

//cart
Route::get('cart',[CartController::class, 'showcart'])->name('cart');
Route::post('cart/add', [CartController::class,'addcart'])->name('add.cart');
Route::post('cart/hapus', [CartController::class,'hapus'])->name('delete.cart');
Route::post('create-order',[DetailOrderController::class,'orderDetail'])->name('orderDetail');
Route::get('get-tabel',['CartController@addNoTabel'])->name('get-tabel');
