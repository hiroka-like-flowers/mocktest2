@extends('layouts.default')
<!-- 修正申請承認画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/admin_approve.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.admin_header')
<div class="container">
    <h1 class="title">勤怠詳細</h1>
    <form class="detail-form" action="{{ route('admin.approve', $attendanceRequest->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name">名前</span>
            </div>
            <div class="detail-form__content-name">
                <input type="text" class="detail-form__input" value="{{ $user->name }}" readonly>
            </div>
        </div>
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name">日付</span>
            </div>
            <div class="detail-form__content-name">
                <input type="date" class="detail-form__input" value="{{ $attendance->work_date->format('Y-m-d') }}" readonly>
            </div>
        </div>
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name__a">出勤・退勤</span>
            </div>
            <div class="detail-form__content-name__a">
                <input type="time" class="detail-form__input-unit" name="clock_in"  value="{{ optional($attendance->clock_in)->format('H:i') }}"  readonly>
                <span class="working-time">~</span>
                <input type="time" class="detail-form__input-unit" name="clock_out"  value="{{ optional($attendance->clock_out)->format('H:i') }}" readonly>
            </div>
        </div>
        @foreach ($attendance->breaks as $index => $break)
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name">休憩{{ $index + 1 }}</span>
            </div>
            <div class="detail-form__content-name">
                <input type="time" class="detail-form__input-unit" value="{{ optional($break->break_start)->format('H:i') }}" readonly>
                <span class="working-time">~</span>
                <input type="time" class="detail-form__input-unit" value="{{ optional($break->break_end)->format('H:i') }}" readonly>
            </div>
        </div>
        @endforeach
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name">備考</span>
            </div>
            <div class="detail-form__content-name">
                <textarea name="note" class="detail-form__textarea" readonly>{{ old('note', $attendance->note) }}</textarea>
            </div>
        </div>
        @if($attendanceRequest->status === 'pending')
            <button class="detail-button" type="submit">承認</button>
        @else
            <button class="detail-button_a" disabled>承認済み</button>
        @endif
    </form>
</div>

@endsection