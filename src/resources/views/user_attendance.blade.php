@extends('layouts.default')
<!-- 勤怠登録画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/user_attendance.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.user_header')
<div class="container">
    <form action="/user_attendance" method="POST" class="attendance">
        @csrf
        @if ($status === '勤務外')
            <div class="attendance_center">
                <div class="status">勤務外</div>
                <div class="date">{{ now()->format('Y年m月d日(D)') }}</div>
                <div class="time">{{ now()->format('H:i') }}</div>
                <button name="action" value="clock_in" class="attendance_button">出勤</button>
            </div>
        @elseif ($status === '出勤中')
            <div class="attendance_center">
                <div class="status">出勤中</div>
                <div class="date">{{ $attendance->work_date->format('Y年m月d日(D)') }}</div>
                <div class="time">{{ $attendance->clock_in->format('H:i') }}</div>
                <button name="action" value="clock_out" class="attendance_button">退勤</button>
                <button name="action" value="break_start" class="attendance_button-right">休憩入</button>
            </div>
        @elseif ($status === '休憩中')
            <div class="attendance_center">
                <div class="status">休憩中</div>
                <div class="date">{{ $attendance->work_date->format('Y年m月d日(D)') }}</div>
                <div class="time">{{ $attendance->break_start->format('H:i') }}</div>
                <button name="action" value="break_end" class="attendance_button--a">休憩戻</button>
            </div>
        @elseif ($status === '退勤済')
            <div class="attendance_center">
                <div class="status">退勤済</div>
                <div class="date">{{ $attendance->work_date->format('Y年m月d日(D)') }}</div>
                <div class="time">{{ $attendance->clock_out->format('H:i') }}</div>
                <p class="message">お疲れ様でした。</p>
            </div>
        @endif
    </form>
</div>
@endsection