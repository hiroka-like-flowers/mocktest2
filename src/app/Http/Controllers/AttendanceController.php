<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\BreakTime;
use App\Models\AttendanceRequest;

class AttendanceController extends Controller
{
    /* ユーザー側 */
    public function index(Request $request)
    {

        $currentMonth = $request->month
        ? Carbon::parse($request->month)->startOfMonth()
        : now()->startOfMonth();

        $attendances = Attendance::with('breaks')->where('user_id', auth()->id())
        ->whereBetween('work_date', [
            $currentMonth->copy()->startOfMonth(),
            $currentMonth->copy()->endOfMonth(),
        ])->get();

        $todayAttendance = Attendance::with('breaks')->where('user_id', auth()->id())
        ->whereDate('work_date', today())->first();

        $status = '勤務外';

        if($todayAttendance){
            if ($todayAttendance->clock_in && !$todayAttendance->clock_out) {
                $onBreak = $todayAttendance->breaks()->whereNull('break_end')->exists();
                $status = $onBreak ? '休憩中' : '勤務中';
            } elseif ($todayAttendance->clock_out) {
                $status = '退勤済';
            }
        }

        return view('user_attendance', [
            'attendances' => $attendances, 'currentMonth' => $currentMonth, 'status' => $status,
            'attendance' => $todayAttendance,
        ]);
    }/* 勤怠登録 */

    public function show(Attendance $attendance)
    {
        $attendance->load('breaks', 'user');
        return view('user_detail', compact('attendance'));
    }/* 勤怠一覧表示 */

    public function list(Request $request)
    {
        $currentMonth = $request->month
        ? Carbon::parse($request->month)->startOfMonth()
        : now()->startOfMonth();

        $attendances = Attendance::with('user')->whereBetween('work_date', [
            $currentMonth->copy()->startOfMonth(),
            $currentMonth->copy()->endOfMonth(),
        ])->orderBy('work_date')->get();
        return view('user_list', compact('attendances', 'currentMonth'));
    }/* ユーザー一覧表示 */

    public function clockIn()
    {
        Attendance::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'work_date' => today(),
            ],
            [
                'clock_in' => now(),
            ]
        );
        return back();
    }/* 出勤ボタン */

    public function clockOut()
    {
        $attendance = Attendance::where('user_id', auth()->id())
            ->whereDate('work_date', today())
            ->firstOrFail();

        $attendance->update([
            'clock_out' => now(),
        ]);

        return back();
    }/* 退勤ボタン */

    public function breakStart()
    {
        $attendance = Attendance::where('user_id', auth()->id())
            ->whereDate('work_date', today())
            ->firstOrFail();

        $attendance->breaks()->create([
            'break_start' => now(),
        ]);

        return back();
    }/* 休憩開始ボタン */

    public function breakEnd()
    {
        $attendance = Attendance::where('user_id', auth()->id())
            ->whereDate('work_date', today())
            ->firstOrFail();
        $break = $attendance->breaks()->whereNull('break_end')->latest()->firstOrFail();
        $break->update([
            'break_end' => now(),
        ]);

        return back();
    }/* 休憩終了ボタン */

    public function requestIndex()
    {
        $requests = [];
        return view('user_stamp_correction_request', compact('requests'));
    }/* 修正申請一覧表示 */

    public function update(Request $request, Attendance $attendance)
    {
        $requestRecord = AttendanceRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => auth()->id(),
            'requested_clock_in' => $request->clock_in,
            'requested_clock_out' => $request->clock_out,
            'reason' => $request->note,
        ]);

        if ($request->breaks) {
            foreach ($request->breaks as $break) {
                $requestRecord->breaks()->create([
                    'break_start' => $break['start'],
                    'break_end' => $break['end'],
                ]);
            }
        }
        return redirect()->back()->with('message', '承認待ちのため修正はできません。');
    }/* 修正申請 */

    /* 管理者側 */
    public function adminList(Request $request)
    {
        $currentDay = $request->day
        ? Carbon::parse($request->day)
        : now();

        $attendances = Attendance::with(['user', 'breaks'])
        ->whereDate('work_date', $currentDay)
        ->get();
        return view('admin_list', compact('attendances', 'currentDay'));
    }/* 管理者側勤怠一覧表示 */

    public function adminIndex(Request $request, Attendance $attendance)
    {
        $attendance->load('breaks', 'user');
        $hasPendingRequest = AttendanceRequest::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->exists();
        return view('admin_attendance', compact('attendance', 'hasPendingRequest'));
    }/* 管理者側勤怠詳細 */

    public function adminUpdate(Request $request, Attendance $attendance)
    {
        if ($attendance->requests()->where('status', 'pending')->exists()) {
            return back()->with('error', '承認待ちのため修正はできません。');
        }

        AttendanceHistory::create([
            'attendance_id' => $attendance->id,
            'actor_type' => 'admin',
            'actor_id' => auth()->id(),
            'before_clock_in' => $attendance->clock_in,
            'after_clock_in' => $request->clock_in,
            'before_clock_out' => $attendance->clock_out,
            'after_clock_out' => $request->clock_out,
            'note' => $request->note,
        ]);
        $attendance->update([
            'clock_in' => $request->clock_in,
            'clock_out' => $request->clock_out,
            'note' => $request->note,
            'status' => 'approved',
        ]);

        foreach ($request->breaks as $breakId => $break) {
            $breakTime = BreakTime::find($breakId);

            BreakHistory::create([
                'break_id' => $breakTime->id,
                'attendance_id' => $attendance->id,
                'actor_type' => 'admin',
                'actor_id' => auth()->id(),
                'before_break_start' => $breakTime->break_start,
                'after_break_start' => $break['start'],
                'before_break_end' => $breakTime->break_end,
                'after_break_end' => $break['end'],
                'note' => $request->note,
            ]);
            $breakTime->update([
                'break_start' => $break['start'],
                'break_end' => $break['end'],
            ]);
        }
        return back()->with('success', '承認済み');
    }/* 管理者側勤怠詳細 */

    /* public function adminApproveShow(AttendanceRequest $attendanceRequest)
    {
        $attendanceRequest->load('attendance.breaks', 'user');

        return view('admin_approve', [
            'attendance' => $attendanceRequest->attendance,
            'user' => $attendanceRequest->user,
            'attendanceRequest' => $attendanceRequest,
        ]);
    }/* 管理者側修正申請 */
    public function adminApproveShow($id)
    {
        $attendanceRequest = AttendanceRequest::find($id);
        if (!$attendanceRequest) {
            abort(404, '申請データは存在しない');
        }
        $attendanceRequest->load('attendance.breaks', 'user');
        return view('admin_approve', [
            'attendance' => $attendanceRequest->attendance,
            'user' => $attendanceRequest->user,
            'attendanceRequest' => $attendanceRequest,
        ]);
    }/* テスト用。後で消す */

    public function approve(AttendanceRequest $attendanceRequest)
    {
        DB::transaction(function () use ($attendanceRequest) {
            $attendance = $attendanceRequest->attendance;
            $attendance->update([
                'clock_in' => $attendanceRequest->requested_clock_in,
                'clock_out' => $attendanceRequest->requested_clock_out,
            ]);

            foreach ($attendance->breaks as $break) {
                $break->update([
                    'break_start' => $break->requested_break_start,
                    'break_end' => $break->requested_break_end,
                ]);
            }
            $attendanceRequest->update([
                'status' => 'approved'
            ]);
        });

        return back()->with('success', '修正済み');
    }/* 管理者側修正申請 */

    public function staffListShow()
    {
        $users = User::select('id', 'name', 'email')->get();
        return view('admin_staff_list', compact('users'));
    }/* 管理者側スタッフ一覧表示画面 */

    public function staffList(Request $request, $user_id)
    {
        $currentMonth = $request->month
        ? Carbon::parse($request->month)->startOfMonth()
        : now()->startOfMonth();

        /* $user = User::findOrFail($user_id);　Seeding入れたら下を消す */
        $user = User::find($user_id);
        if (!$user) {
            $user = (object)[
                'id' => 0,
                'name' => 'テストユーザー',
            ];
        }

        $attendances = collect();
        /* $attendances = Attendance::where('user_id', $user_id)
        ->whereBetween('work_date', [
            $currentMonth->copy()->startOfMonth(),
            $currentMonth->copy()->endOfMonth(),
        ])->orderBy('work_date')
        ->get(); Seeding入れたら上を消す*/

        return view('admin_staff', compact('user', 'attendances', 'currentMonth', 'user_id'));
    }/* 管理者側スタッフ別勤怠一覧表示 */

    public function adminRequestList(Request $request)
    {
        $status = $request->query('status', 'pending');
        $requests = AttendanceRequest::with('user', 'attendance')
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin_stamp_correction_request', compact('requests', 'status'));
    }/* 管理者側修正申請一覧 */
}
