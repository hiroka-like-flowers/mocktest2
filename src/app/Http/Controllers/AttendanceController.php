<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Carbon\Carbon;
use App\Models\Attendance;
use App\Models\BreakModel;
use App\Models\AttendanceRequest;
use App\Models\AttendanceHistory;
use App\Models\BreakHistory;
use App\Models\AttendanceRequestBreak;
use App\Models\Admin;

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
                $status = $onBreak ? '休憩中' : '出勤中';
            } elseif ($todayAttendance->clock_out) {
                $status = '退勤済';
            }
        }

        return view('user_attendance', [
            'attendances' => $attendances, 'currentMonth' => $currentMonth, 'status' => $status,
            'attendance' => $todayAttendance,
        ]);
    }/* 勤怠登録 */

    public function storeIndex(Request $request)
    {
        $action = $request->action;

        if (!auth()->check()) {
            return redirect('/login');
        }
        $userId = auth()->id();

        $attendance = Attendance::firstOrCreate(
            [
                'user_id' => $userId,
                'work_date' => today(),
            ],
        );
        if ($action === 'clock_in') {
            $attendance->update(['clock_in' => now()]);
        }
        if ($action === 'clock_out') {
            $attendance->update(['clock_out' => now()]);
        }
        if ($action === 'break_start') {
            $attendance->breaks()->create(['break_start' => now()]);
        }
        if ($action === 'break_end') {
            $attendance->breaks()
            ->whereNull('break_end')
            ->latest()
            ->first()
            ?->update(['break_end' => now()]);
        }
        return redirect()->route('attendance.index');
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
    }/* 勤怠一覧表示 */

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

    public function requestIndex(Request $request)
    {
        $status = $request->status ?? 'pending';

        $requests = AttendanceRequest::with('attendance')
            ->where('user_id', auth()->id())
            ->where('status', $status)
            ->latest()
            ->get();

        return view('user_stamp_correction_request', compact('requests', 'status'));
    }/* 修正申請一覧表示 */

    public function update(Request $request, Attendance $attendance)
    {
        $date = $attendance->clock_in->format('Y-m-d');

        $attendanceRequest = AttendanceRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => auth()->id(),
            'requested_clock_in' => $request->clock_in ? $attendance->work_date->format('Y-m-d') . ' ' . $request->clock_in : null,
            'requested_clock_out' => $request->clock_out ? $attendance->work_date->format('Y-m-d') . ' ' . $request->clock_out : null,
            'note' => $request->note,
        ]);

        if ($request->breaks) {
            foreach ($request->breaks as $breakId => $break) {
                \App\Models\AttendanceRequestBreak::create([
                    'attendance_request_id' => $attendanceRequest->id,
                    'break_id' => $breakId,
                    'requested_break_start' => $break['start'] ? $attendance->work_date->format('Y-m-d') . ' ' . $break['start'] : null,
                    'requested_break_end' => $break['end'] ? $attendance->work_date->format('Y-m-d') . ' ' . $break['end'] : null,
                ]);
            }
        }
        return back()->with('message', '承認待ちのため修正はできません。');
    }/* 勤怠詳細・修正申請 */

    /* 管理者側 */
    public function adminList(Request $request)
    {
        if ($request->day) {
            try {
                $currentDay = Carbon::createFromFormat('Y-m-d', $request->day);
            } catch (\Exception $e) {
                $currentDay = now();
            }
        } else {
            $currentDay = now();
        }

        $attendances = Attendance::with(['user', 'breaks'])
        ->whereDate('work_date', $currentDay)
        ->get();
        return view('admin_list', compact('attendances', 'currentDay'));
    }/* 管理者側勤怠一覧表示 */

    public function adminIndex(Request $request, Attendance $attendance)
    {
        $attendance->load('breaks', 'user');
        $currentDay = $attendance->work_date;

        $hasPendingRequest = AttendanceRequest::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->exists();

        return view('admin_attendance', compact('attendance', 'currentDay', 'hasPendingRequest'));
    }/* 管理者側勤怠詳細 */

    public function adminUpdate(Request $request, Attendance $attendance)
    {
        if ($attendance->requests()->where('status', 'pending')->exists()) {
            return back()->with('error', '承認待ちのため修正はできません。');
        }

        DB::transaction(function () use ($request, $attendance) {
            AttendanceHistory::create([
                'attendance_id' => $attendance->id,
                'admin_id' => auth('admin')->id(),
                'actor_type' => 'admin',
                'actor_id' => auth('admin')->id(),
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
            $attendance->requests()
                ->where('status', 'pending')
                ->update(['status' => 'approved']);

            if ($request->breaks) {
                foreach ($request->breaks as $breakId => $break) {
                    $breakTime = $attendance->breaks()->where('id', $breakId)->first();
                    if (!$breakTime) continue;

                    BreakHistory::create([
                        'break_id' => $breakTime->id,
                        'attendance_id' => $attendance->id,
                        'admin_id' => auth('admin')->id(),
                        'actor_type' => 'admin',
                        'actor_id' => auth('admin')->id(),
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
            }
        });

        return redirect()->back()->with('success', '承認済み');
    }/* 管理者側勤怠詳細 */

    public function adminApproveShow(AttendanceRequest $attendanceRequest)
    {
        $attendanceRequest->load('attendance.breaks', 'user');

        return view('admin_approve', [
            'attendance' => $attendanceRequest->attendance,
            'user' => $attendanceRequest->user,
            'attendanceRequest' => $attendanceRequest,
        ]);
    }/* 管理者側修正申請 */

    public function approve(AttendanceRequest $attendanceRequest)
    {
        DB::transaction(function () use ($attendanceRequest) {
            $attendance = $attendanceRequest->attendance;

            $attendance->update([
                'clock_in' => $attendanceRequest->requested_clock_in,
                'clock_out' => $attendanceRequest->requested_clock_out,
                'note' => $attendanceRequest->note,
            ]);

            foreach ($attendanceRequest->requestBreaks as $requestBreak) {
                if ($requestBreak->break) {
                    $requestBreak->break->update([
                        'break_start' => $requestBreak->requested_break_start,
                        'break_end' => $requestBreak->requested_break_end,
                    ]);
                }
            }
            $attendanceRequest->update([
                'status' => 'approved'
            ]);
        });

        return back()->with('success', '承認済み');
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

        $user = User::findOrFail($user_id);

        $attendances = Attendance::with('breaks')->where('user_id', $user_id)
        ->whereBetween('work_date', [
            $currentMonth->copy()->startOfMonth(),
            $currentMonth->copy()->endOfMonth(),
        ])->orderBy('work_date')
        ->get();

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
