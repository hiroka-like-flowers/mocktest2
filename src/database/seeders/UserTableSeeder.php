<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //admin
        $param = [
            'name' => '管理者',
            'email' => 'admin@coachtech.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ];
        User::create($param);
        //user
        $param = [
            [
                'name' => '西 伶奈',
                'email' => 'reina.n@coachtech.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => '山田 太郎',
                'email' => 'taro.y@coachtech.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => '増田 一世',
                'email' => 'issei.m@coachtech.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => '山本 敬吉',
                'email' => 'keikichi.y@coachtech.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => '秋田 朋美',
                'email' => 'tomomi.a@coachtech.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
            [
                'name' => '中西 教夫',
                'email' => 'norio.n@coachtech.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
        ];
        User::create($param);
    }
}
