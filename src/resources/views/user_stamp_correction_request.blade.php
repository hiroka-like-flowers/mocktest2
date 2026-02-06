@extends('layouts.default')
<!-- 申請一覧画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/user_stamp.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.user_header')
<div class="container">
    <h1 class="title">申請一覧</h1>
    <div class="border">
        <ul class="border_list">
            <li>
                <a href="{{ route('user.request.list', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'active' : '' }}">承認待ち</a>
            </li>
            <li>
                <a href="{{ route('user.request.list', ['status' => 'approved']) }}" class="{{ $status === 'approved' ? 'active' : '' }}">承認済み</a>
            </li>
        </ul>
    </div>
    <table class="user_table">
        <thead>
            <tr class="table_row">
                <th class="table-header_condition">状態</th>
                <th class="table-header_name">名前</th>
                <th class="table-header_date">対象日時</th>
                <th class="table-header_reason">申請理由</th>
                <th class="table-header_request-day">申請日時</th>
                <th class="table-header_detail">詳細</th>
            </tr>
        </thead>
        <tbody>
            @if (empty($requests))
                <tr>
                    <td colspan="6">申請データはないです</td>
                </tr>
            @else
                @foreach ($requests as $request)
                <tr class="table_row">
                    <td class="table--content">
                        {{ $request->status }}
                    </td>
                    <td class="table--content">
                        {{ $request->user->name }}
                    </td>
                    <td class="table--content">
                        {{ $request->attendance->work_date->format('Y/m/d') }}
                    </td>
                    <td class="table--content">
                        {{ $request->note }}
                    </td>
                    <td class="table--content">
                        {{ $request->created_at->format('Y/m/d') }}
                    </td>
                    <td class="table--content">
                        <a href="{{ route('attendance.show', $request->attendance->id) }}" class="detail_link">詳細</a>
                    </td>
                </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>
@endsection