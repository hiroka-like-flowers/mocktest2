@extends('layouts.default')
<!-- 勤怠一覧画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/admin_list.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.admin_header')
<div class="container">
    <h1 class="title">{{ $currentDay->format('Y年m月d日') }}の勤怠</h1>
    <table class="table_header">
        <thead>
            <tr class="month_navigation">
                <th class="prev_month">
                    <a href="{{ route('admin.attendance.list', ['day' => $currentDay->copy()->subDay()->format('Y-m-d') ]) }}">←前日</a>
                </th>
                <th class="current_month">
                    <form action="{{ route('admin.attendance.list') }}" method="GET">
                        <button type="submit">🗓️</button>
                        {{ $currentDay->format('Y/m/d') }}
                    </form>
                </th>
                <th class="next_month">
                    <a href="{{ route('admin.attendance.list', ['day' => $currentDay->copy()->addDay()->format('Y-m-d') ]) }}">翌日→</a>
                </th>
            </tr>
        </thead>
    </table>
    <table class="user_table">
        <thead>
            <tr class="table_row">
                <th class="table-header_user-name">名前</th>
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
                    {{ $attendance->user->name }}
                </td>
                <td class="table--content">
                    {{ $attendance->clock_in ? $attendance->clock_in->format('H:i') : '-' }}
                </td>
                <td class="table--content">
                    {{ $attendance->clock_out ? $attendance->clock_out->format('H:i') : '-' }}
                </td>
                <td class="table--content">
                    @php
                        $breakMinutes = $attendance->breaks->sum(function ($break) {
                            if ($break->break_start && $break->break_end) {
                                return $break->break_start->diffInMinutes($break->break_end);
                            }
                            return 0;
                        });
                    @endphp

                    @if ($breakMinutes > 0)
                        {{ \Carbon\CarbonInterval::minutes($breakMinutes)->format('%H:%I') }}
                    @else
                        -
                    @endif
                </td>
                <td class="table--content">
                    @if ($attendance->clock_in && $attendance->clock_out)
                        @php
                            $workMinutes = $attendance->clock_in->diffInMinutes($attendance->clock_out);
                            $breakMinutes = $attendance->breaks->sum(function ($break) {
                                if ($break->break_start && $break->break_end) {
                                    return $break->break_start->diffInMinutes($break->break_end);
                                }
                                return 0;
                            });
                            $actualMinutes = $workMinutes - $breakMinutes;
                        @endphp
                        {{ \Carbon\CarbonInterval::minutes($actualMinutes)->format('%H:%I') }}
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
</div>
@endsection