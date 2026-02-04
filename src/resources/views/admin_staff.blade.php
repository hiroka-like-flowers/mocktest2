@extends('layouts.default')
<!-- スタッフ別勤怠一覧画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/admin_staff.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.admin_header')
<div class="container">
    <h1 class="title">{{ $user->name }}さんの勤怠</h1>
    <table class="table_header">
        <thead>
            <tr class="month_navigation">
                <th class="prev_month">
                    <a href="{{ route('admin.staff', ['user_id' => $user->id, 'month' => $currentMonth->copy()->subMonth()->format('Y-m') ]) }}">←前月</a>
                </th>
                <th class="current_month">
                    <form action="{{ route('admin.staff', ['user_id' => $user->id]) }}" method="GET">
                        <button type="submit">🗓️</button>
                        {{ $currentMonth->format('Y/m') }}
                    </form>
                </th>
                <th class="next_month">
                <a href="{{ route('admin.staff',     ['user_id' => $user->id, 'month' => $currentMonth->copy()->addMonth()->format('Y-m') ]) }}">翌月→</a>
                </th>
            </tr>
        </thead>
    </table>
    <table class="user_table">
        <thead>
            <tr class="table_row">
                <th class="table-header_work-date">日付</th>
                <th class="table-header_clock-in">出勤</th>
                <th class="table-header_clock-out">退勤</th>
                <th class="table-header_break-time">休憩</th>
                <th class="table-header_total">合計</th>
                <th class="table-header_detail">詳細</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($attendances as $attendance)
            <tr class="table_row">
                <td class="table--content">
                    {{ $attendance->work_date->format('m月d日(D)') }}
                </td>
                <td class="table--content">
                    {{ $attendance->clock_in ? $attendance->clock_in->format('H:i') : '-' }}
                </td>
                <td class="table--content">
                    {{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '-' }}
                </td>
                <td class="table--content">
                    @if ($attendance->break_start && $attendance->break_end)
                        {{ \Carbon\CarbonInterval::minutes($attendance->break_start->diffInMinutes($attendance->break_end))->format('%H:%I') }}
                    @else
                        -
                    @endif
                </td>
                <td class="table--content">
                    @if ($attendance->clock_in && $attendance->clock_out)
                        @php
                            $workMinutes = $attendance->clock_in->diffInMinutes($attendance->clock_out);
                            $breakMinutes = ($attendance->break_start && $attendance->break_end) ? $attendance->break_start->diffInMinutes($attendance->break_end) : 0;
                            $actualMinutes = $workMinutes - $breakMinutes;
                        @endphp
                        {{ \Carbon\CarbonInterval::minutes( $actualMinutes)->format('%H:%I') }}
                    @else
                        -
                    @endif
                </td>
                <td class="table--content">
                    <a href="{{ route('admin.attendance.show', $attendance->id) }}" class="detail_link">詳細</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="button">
        <button class="CSV-button" type="submit">CSV出力</button>
    </div>
</div>
@endsection