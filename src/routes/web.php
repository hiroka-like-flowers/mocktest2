<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserController;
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
Route::middleware(['auth'])->group(function () {
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'storeIndex']);/* 勤怠登録画面 */
    Route::get('/attendance/list', [AttendanceController::class, 'list'])->name('user.list');/* 勤怠一覧 */
    Route::get('/attendance/detail/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');/* 勤怠詳細画面 */
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');/* 勤怠詳細 */
    Route::get('/stamp_correction_request/list', [AttendanceController::class, 'requestIndex'])->name('user.request.list');/* 申請一覧 */
    Route::post('/logout', [UserController::class, 'Userlogout'])->name('logout');
});
/* admin */
Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('/attendance/list', [AttendanceController::class, 'adminList'])->name('admin.attendance.list');/* 勤怠一覧 */
    Route::get('/attendance/{attendance}', [AttendanceController::class, 'adminIndex'])->name('admin.attendance.show');
    Route::put('/attendance/{attendance}', [AttendanceController::class, 'adminUpdate'])->name('admin.attendance.update');/* 勤怠詳細画面 */
    Route::get('/staff/list', [AttendanceController::class, 'staffListShow'])->name('admin.staff.list');/* スタッフ一覧 */
    Route::get('/attendance/staff/{user}', [AttendanceController::class, 'staffList'])->name('admin.staff');/* スタッフ別勤怠一覧 */
    Route::get('/stamp_correction_request/list', [AttendanceController::class, 'adminRequestList'])->name('admin.request.list');/* 申請一覧 */
    Route::get('/stamp_correction_request/approve/{attendanceRequest}', [AttendanceController::class, 'adminApproveShow'])->name('admin.approve.show');
    Route::put('/stamp_correction_request/approve/{attendanceRequest}', [AttendanceController::class, 'approve'])->name('admin.approve');/* 修正申請承認画面 */
    Route::post('/logout', [UserController::class, 'Adminlogout'])->name('admin.logout');
});
Route::post('/register', [UserController::class, 'storeUser'])->name('register');
Route::post('/login', [UserController::class, 'loginUser'])->name('login');
Route::post('/admin/login', [UserController::class, 'loginAdmin'])->name('admin.login');
Route::get('/admin/login', function () {
    return view('auth.admin_login');
});
Route::get('/auth/mail', function () {
    return view('auth/mail');
});

