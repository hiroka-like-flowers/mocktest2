<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BreakModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Carbon;
use App\Models\Attendance;
use App\Models\User;

class AttendanceTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::all();

        foreach ($users as $user) {
            for ($i = 0; $i < 6; $i++) {
                $date = Carbon::today()->subDays($i);

                $attendance = Attendance::create([
                    'user_id' => $user->id,
                    'work_date' => $date,
                    'clock_in' => $date->copy()->setTime(9, 0),
                    'clock_out' => $date->copy()->setTime(18, 0),
                    'note' => null,
                    'status' => 'approved',
                ]);
                BreakModel::create([
                    'attendance_id' => $attendance->id,
                    'break_start' => $date->copy()->setTime(12, 0),
                    'break_end' => $date->copy()->setTime(13, 0),
                ]);
                BreakModel::create([
                    'attendance_id' => $attendance->id,
                    'break_start' => $date->copy()->setTime(15, 0),
                    'break_end' => $date->copy()->setTime(15, 15),
                ]);
            }
        }
    }
}
