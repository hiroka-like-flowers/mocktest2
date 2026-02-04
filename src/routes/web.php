<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Auth;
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
/* user */
Route::get('/user_attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/user_attendance', [AttendanceController::class, 'storeIndex']);/* 勤怠登録画面 */
/* ミドルウェアを入れる際verifiedを入れる */
Route::get('/user_detail/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');/* 勤怠詳細画面 */
Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');/* 勤怠詳細 */
Route::get('/user_list', [AttendanceController::class, 'list']);/* 勤怠一覧 */
Route::get('/user_stamp_correction_request', [AttendanceController::class, 'requestIndex']);/* 申請一覧 */

/* admin */
Route::get('/admin_attendance/{attendance}', [AttendanceController::class, 'adminIndex'])->name('admin.attendance.show');
Route::put('/admin_attendance/{attendance}', [AttendanceController::class, 'adminUpdate'])
->name('admin.attendance.update');/* 勤怠詳細画面 */
Route::get('/admin_approve/{attendanceRequest}', [AttendanceController::class, 'adminApproveShow'])->name('admin.approve.show');
Route::put('/admin_approve/{attendanceRequest}', [AttendanceController::class, 'approve'])->name('admin.approve');/* 修正申請承認画面 */
Route::get('/admin_staff_list', [AttendanceController::class, 'staffListShow']);/* スタッフ一覧 */
Route::get('/admin_staff/{user_id}', [AttendanceController::class, 'staffList'])->name('admin.staff');/* スタッフ別勤怠一覧 */
Route::get('/admin_list', [AttendanceController::class, 'adminList']);/* 勤怠一覧 */
Route::get('/admin_stamp_correction_request', [AttendanceController::class, 'adminRequestList'])->name('admin.request.list');/* 申請一覧 */

/* auth */
Route::get('/auth/user_login', function () {
    return view('auth/user_login');
});
Route::get('/auth/register', function () {
    return view('auth.register');
});
Route::get('/auth/admin_login', function () {
    return view('auth/admin_login');
});
Route::get('/auth/mail', function () {
    return view('auth/mail');
});
