<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\HomeController;
use App\Http\Controllers\API\PostInquiryController;
use App\Http\Controllers\API\DriverController;


/* ------------------------ UNAUTHENTICATED ROUTES ------------------ */

// AUTH ROUTES
Route::controller(AuthController::class)->group(function() {
    Route::post('register', 'register')->name('register');
    Route::post('send-otp', 'sendOTP')->name('user.send.otp');
    Route::post('verify-otp', 'verifyOTP')->name('user.verify.otp');
    Route::post('login', 'login')->name('user.login');
    Route::post('forgot-password', 'forgotPassword')->name('forgot.password');
    Route::post('reset-password', 'resetPassword')->name('reset.password');
});
    
// HOME ROUTES
Route::controller(HomeController::class)->group(function() {
    Route::get('privacy-policy', 'PrivacyPolicy')->name('privacy_policy');
    Route::get('terms-&-condition', 'tnc')->name('tnc');
    Route::get('reimbursement-list', 'reimbursementListing')->name('reimbursement.list');
    Route::get('get-all-listing-data', 'getAllListing')->name('all.listings');
    Route::get('vehicle-list', 'vehicleListing')->name('vehicle.listing');
});

    
/* -------------------------- AUTHENTICATED ROUTES -------------------------*/
Route::middleware(['auth:sanctum'])->group(function() {
    Route::controller(AuthController::class)->group(function() {
        Route::post('logout', 'Logout')->name('logout');
        Route::get('user-detail', 'userDetail')->name('user.details');
        Route::post('update-user','updateUser')->name('user.update');
        Route::post('delete-account','deleteAccount')->name('delete_account');
        Route::post('change-password', 'changePassword')->name('change.password');
    });
    
    // TRACK ORDERS
    Route::controller(HomeController::class)->group(function() {
        Route::post('track-orders', 'trackOrders')->name('track.orders');
        Route::post('cancel-delivery', 'cancelDelivery')->name('cancel.delivery');
        Route::post('bids', 'Bids')->name('bids');
        Route::post('accept-reject-bid', 'acceptRejectBid')->name('accept.reject.bid');
        Route::get('driver-home', 'driveHome')->name('driver.home');
    });
    
    // Post Inquiry
    Route::get('home-data', [PostInquiryController::class, 'homeData'])->name('home');
    Route::post('post-inquiry', [PostInquiryController::class, 'postInquiry'])->name('post.inquiry');
    Route::post('inquiry-detail', [PostInquiryController::class, 'inquiryDetail'])->name('inquiry.detail');
    
    // DRIVER FLOW
    Route::controller(DriverController::class)->group(function() {
        Route::post('setup-driver-profile', 'setupDriverProfile')->name('setup.driver.profile');
        Route::get('inquiries', 'Inquiries')->name('inquiries');
        Route::get('applied-inquiries', 'appliedInquiries')->name('applied.inquiries');
        Route::post('place-bids', 'placeBids')->name('place.bids');
    });
  Route::put('update-driver-Profile',[AuthController::class,'editProfile']);
    
    
    
    
});

Route::fallback(function() {
    abort('404');
});

