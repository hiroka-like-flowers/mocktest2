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
            $existingDates = Attendance::where('user_id', $user->id)
            ->pluck('work_date')
            ->map(fn ($d) => \Carbon\Carbon::parse($d)->toDateString())
            ->toArray();

            $created = count($existingDates);

            for ($i = 0; $created < 50 && $i < 120; $i++) {
                $date = Carbon::today()->subDays($i)->toDateString();
                if (!in_array($date, $existingDates)) {
                    $attendance = Attendance::create([
                        'user_id' => $user->id,
                        'work_date' => $date,
                        'clock_in' => "$date 09:00:00",
                        'clock_out' => "$date 18:00:00",
                        'note' => null,
                        'status' => 'approved',
                    ]);
                    BreakModel::create([
                        'attendance_id' => $attendance->id,
                        'break_start' => "$date 12:00:00",
                        'break_end' => "$date 13:00:00",
                    ]);
                    BreakModel::create([
                        'attendance_id' => $attendance->id,
                        'break_start' => "$date 15:00:00",
                        'break_end' => "$date 15:15:00",
                    ]);
                    $created++;
                }
            }
        }
    }
}
