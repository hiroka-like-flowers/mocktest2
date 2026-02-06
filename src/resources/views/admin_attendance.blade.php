@extends('layouts.default')
<!-- 勤怠詳細画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/admin_attendance.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.admin_header')
<div class="container">
    <h1 class="title">勤怠詳細</h1>
    <form class="detail-form" action="{{ route('admin.attendance.update', $attendance->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name">名前</span>
            </div>
            <div class="detail-form__content-name">
                <input type="text" class="detail-form__input" value="{{ $attendance->user->name }}" readonly>
            </div>
        </div>
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name">日付</span>
            </div>
            <div class="detail-form__content-name">
                <input type="date" class="detail-form__input" value="{{ $currentDay->format('Y-m-d') }}" readonly>
            </div>
        </div>
        <div class="detail-form__group">
            <div class="detail-form__heading">
                <span class="detail-form__heading-name__a">出勤・退勤</span>
            </div>
            <div class="detail-form__content-name__a">
                <input type="time" name="clock_in" class="detail-form__input-unit" value="{{ optional($attendance->clock_in)->format('H:i') }}" >
                <span class="working-time">~</span>
                <input type="time" name="clock_out" class="detail-form__input-unit" value="{{ optional($attendance->clock_out)->format('H:i') }}" >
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
                <textarea name="note" class="detail-form__textarea" >{{ old('note', $attendance->note) }}</textarea>
            </div>
        </div>
        @error('breaks')
            <p class="detail-error-message">{{ $message }}</p>
        @enderror
        @if(!empty($hasPendingRequest))
            <p class="alert">
                承認待ちのため修正はできません。
            </p>
        @else
            <button class="detail-button" type="submit">修正</button>
            @if (session('success'))
                <p class="detail-message">{{ session('success') }}</p>
            @endif
        @endif
    </form>
</div>
@endsection
