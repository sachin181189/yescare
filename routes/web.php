<?php

use App\Http\Controllers\Maincontroller;
use App\Http\Controllers\RazorpayPaymentController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\CentreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get("/", [Maincontroller::class,'index']);
Route::get("health-worker", [Maincontroller::class,'health_worker']);
Route::get("health-plan", [Maincontroller::class,'health_plan']);
Route::get("field-worker", [Maincontroller::class,'field_worker']);
Route::get("members", [Maincontroller::class,'members']);
Route::get("login", [Maincontroller::class,'login']);
Route::post("user-auth", [Maincontroller::class,'userLogin'])->name('user-auth');
Route::get("contact-us", [Maincontroller::class,'contact_us']);
Route::get("logout", [Maincontroller::class,'logout']);
Route::get("privacy-policy", [Maincontroller::class,'privacy_policy']);
Route::get("term-condition", [Maincontroller::class,'term_condition']);
Route::get("{type}/term-condition", [Maincontroller::class,'term_condition']);
Route::get("about-us", [Maincontroller::class,'about_us']);
Route::get("donation", [Maincontroller::class,'donation']);
Route::post("/save-contact-us", [Maincontroller::class,'saveContactUs'])->name('save-contact-us');
Route::get("forget-password", [Maincontroller::class,'forget_password'])->name('forget-password');
Route::post("/send-otp", [Maincontroller::class,'sendOtp'])->name('send-otp');
Route::post("/verify-otp", [Maincontroller::class,'verifyOtp'])->name('verify-otp');
Route::post("check-referral", [Maincontroller::class,'checkRefferalCode'])->name('check-referral');
Route::post('save-health-worker', [Maincontroller::class, 'save_health_worker'])->name('save.health.worker');
Route::post('save-field-worker', [Maincontroller::class, 'save_field_worker'])->name('save.field.worker');
Route::get('our-videos', [Maincontroller::class, 'our_videos'])->name('our_videos');
Route::get('careers', [Maincontroller::class, 'careers'])->name('careers');
Route::get('apply-for-job', [Maincontroller::class, 'apply_for_job'])->name('apply-for-job');
Route::get('download-certificate', [Maincontroller::class, 'download_certificate'])->name('download-certificate');
Route::post('get-centre-by-searchkey', [Maincontroller::class, 'get_centre_by_searchkey'])->name('get-centre-by-searchkey');
Route::get('download-idcard', [Maincontroller::class, 'download_idcard'])->name('download-idcard');
Route::get('certificate', [Maincontroller::class, 'certificate'])->name('certificate');
Route::get('tieup-centre', [Maincontroller::class, 'tieup_centre_list'])->name('tieup-centre');
Route::get('centre-tie-up', [Maincontroller::class, 'centre_tie_up'])->name('centre-tie-up');
Route::post('save-centre', [Maincontroller::class, 'save_centre'])->name('save-centre');
Route::post('yes-member-store', [RazorpayPaymentController::class, 'yes_member_store'])->name('yes.member.store');
Route::post('yes-member-payment-success', [RazorpayPaymentController::class, 'yes_member_payment_success'])->name('yes-member-payment-success');
Route::post('apply-job', [RazorpayPaymentController::class, 'apply_job'])->name('apply-job');
Route::post('apply-job-success', [RazorpayPaymentController::class, 'apply_job_success'])->name('apply-job-success');
Route::post('donation-store', [RazorpayPaymentController::class, 'donation_store'])->name('donation.store');
Route::post('donation-store-success', [RazorpayPaymentController::class, 'donation_store_success'])->name('donation-store-success');
Route::get('centre-email-verification', [Maincontroller::class, 'centre_email_verification'])->name('centre-email-verification');

Route::middleware('checkuser')->group(function () {
	
	Route::get("dashboard", [Maincontroller::class,'dashboard']);
	Route::get('send-email', [Maincontroller::class, 'send_email'])->name('send-email');
	Route::post('get-centre-list', [Maincontroller::class, 'get_centre_list'])->name('get-centre-list');
	Route::post('save-vitals-logs', [Maincontroller::class, 'save_vitals_log'])->name('save-vitals-logs');
	Route::post("save-booking", [RazorpayPaymentController::class,'saveBooking'])->name('save-booking'); 
	Route::post('yes-booking-success', [RazorpayPaymentController::class, 'yes_booking_success'])->name('yes-booking-success');
	Route::post("update-user-address", [Maincontroller::class,'update_user_address'])->name('update-user-address');
	Route::post("update-profile", [Maincontroller::class,'update_profile'])->name('update-profile');
	Route::post("update-password", [Maincontroller::class,'update_password'])->name('update-password');
	Route::post("upload-report", [Maincontroller::class,'upload_report'])->name('upload-report');

});

// Admin route
Route::get("yescare-admin", [AdminController::class,'index']);
Route::post("admin/login", [AdminController::class,'login'])->name('admin.login');
Route::get("admin/forget-password", [AdminController::class,'forgetPassword']);
Route::get("admin/change-password", [AdminController::class,'viewResetForm']);
Route::post("admin/send-reset-code", [AdminController::class,'sendResetCode'])->name('send-reset-code');
Route::post("admin/reset-password", [AdminController::class,'resetPassword'])->name('reset-password');

Route::middleware('checkadmin')->group(function () {

	Route::get("admin/dashboard", [AdminController::class,'dashboard']);
	Route::get("admin/logout", [AdminController::class,'logout']);
	Route::get("admin/member-list", [AdminController::class,'memberList']);
	Route::get("admin/health-worker-list", [AdminController::class,'healthWorkerList']);
	Route::get("admin/field-worker-list", [AdminController::class,'fieldWorkerList']);
	Route::post("admin/changestatus", [AdminController::class,'changeStatus'])->name('changestatus');
	Route::get("admin/member-detail/{id}", [AdminController::class,'memberDetail']);
	Route::get("admin/health-worker-detail/{id}", [AdminController::class,'healthWorkerDetail']);
	Route::get("admin/field-worker-detail/{id}", [AdminController::class,'fieldWorkerDetail']);
	Route::get("admin/booking-detail/{id}", [AdminController::class,'bookingDetail']);
	Route::get("admin/booking-list", [AdminController::class,'bookingList'])->name('booking-list');
	Route::get("admin/view-booking/{id}", [AdminController::class,'bookingDetail'])->name('view-booking');
	Route::post("admin/changebookingstatus", [AdminController::class,'changeBookingStatus'])->name('changebookingstatus');
	Route::get("admin/transaction-history", [AdminController::class,'transaction_history'])->name('transaction-history');
	Route::get("admin/donation-list", [AdminController::class,'donation_list'])->name('donation-list');
	Route::get("admin/centre-list", [AdminController::class,'centre_list'])->name('centre-list');
	Route::post("admin/save-centre-data", [AdminController::class,'save_centre'])->name('save-centre-data');
	Route::post("admin/change-centre-status", [AdminController::class,'changeCentreStatus'])->name('change-centre-status');
	Route::post('admin/assign-staff', [AdminController::class, 'assign_staff'])->name('assign-staff');
	Route::post("admin/remove-assign-staff", [AdminController::class,'remove_assign_staff'])->name('remove-assign-staff');
	Route::get("admin/admin-user-list", [AdminController::class,'admin_user_list'])->name('admin-user-list');
	Route::post("admin/save-admin-user", [AdminController::class,'save_admin_user'])->name('save-admin-user');
	Route::post("admin/change-admin-status", [AdminController::class,'changeAdminStatus'])->name('change-admin-status');
	Route::post("admin/save-member", [AdminController::class,'save_member'])->name('save-member');
	Route::get("admin/video-list", [AdminController::class,'video_list'])->name('video-list');
	Route::post("admin/change-video-status", [AdminController::class,'changeVideoStatus'])->name('change-video-status');
	Route::post("admin/save-video", [AdminController::class,'save_video'])->name('save-video');
	Route::post("admin/delete-video", [AdminController::class,'delete_video'])->name('delete-video');
	Route::get("admin/profile", [AdminController::class,'adminProfile']);
	Route::post("update-admin-profile", [AdminController::class,'updateAdminProfile'])->name('update-admin-profile');
	Route::get("admin/query", [AdminController::class,'contactusList']);
	Route::post("admin/deletemessage", [AdminController::class,'deleteMessage'])->name('deletemessage');
	Route::get("admin/centre-settlement", [AdminController::class,'centre_settlement'])->name('centre-settlement');
	Route::get("admin/centre-payment-transfer", [AdminController::class,'centre_payment_transfer'])->name('centre-payment-transfer');
	Route::post("admin/payment-transfer", [AdminController::class,'transferPayment'])->name('payment-transfer');
});

Route::get("yescare-centre", [CentreController::class,'index']);
Route::post("centre/login", [CentreController::class,'login'])->name('centre.login');

Route::middleware('checkcentre')->group(function () {
    Route::get("centre/dashboard", [CentreController::class,'dashboard']);
    Route::get("centre/logout", [CentreController::class,'logout']);
	Route::get("centre/member-list", [CentreController::class,'memberList']);
	Route::get("centre/booking-list", [CentreController::class,'bookingList'])->name('booking-list');
	Route::get("centre/booking-detail/{id}", [CentreController::class,'bookingDetail']);
	Route::get("centre/health-worker-list", [CentreController::class,'healthWorkerList']);
	Route::post("centre/save-centre-member", [CentreController::class,'save_member'])->name('save-centre-member');
	Route::post("centre/save-centre-hw", [CentreController::class,'save_health_worker'])->name('save-centre-hw');
	Route::get("centre/member-detail/{id}", [CentreController::class,'memberDetail']);
	Route::get("centre/health-worker-detail/{id}", [CentreController::class,'healthWorkerDetail']);
	Route::get('download-centre-certificate', [CentreController::class, 'download_centre_certificate'])->name('download-centre-certificate');
	Route::get('centre/account', [CentreController::class, 'account'])->name('account');
	Route::post('centre/save-account-detail', [CentreController::class, 'save_account_detail'])->name('save-account-detail');
	Route::post('centre/centre-upload-report', [CentreController::class, 'upload_report'])->name('centre-upload-report');
	Route::get("centre/centre-branch", [CentreController::class,'centre_branch'])->name('centre-branch');
	Route::get("centre/edit-centre-branch/{id}", [CentreController::class,'edit_centre_branch'])->name('edit-centre-branch');
	Route::post("centre/save-centre-branch", [CentreController::class,'save_centre_branch'])->name('save-centre-branch');
	Route::post("centre/update-centre-branch", [CentreController::class,'update_centre_branch'])->name('update-centre-branch');
	Route::post("centre/change-branch-status", [CentreController::class,'changeBranchStatus'])->name('change-branch-status');
	Route::post("centre/change-booking-status", [CentreController::class,'changeBookingStatus'])->name('change-booking-status');
	Route::get("centre/earning", [CentreController::class,'earning'])->name('earning');
	Route::get("centre/add-centre-member", [CentreController::class,'add_centre_member'])->name('add-centre-member');
	Route::post('centre/centre-member-store', [CentreController::class, 'centre_member_store'])->name('centre.member.store');
	Route::post('centre/centre-member-payment-success', [CentreController::class, 'centre_member_payment_success'])->name('centre-member-payment-success');
});

// Route::get('/test-mail', function () {

//     Mail::raw('This is a test email from Yes Care Foundation.', function ($message) {
//         $message->to('er.sachingaun@gmail.com')
//                 ->subject('SMTP Test Email');
//     });

//     return 'Email sent successfully!';
// });