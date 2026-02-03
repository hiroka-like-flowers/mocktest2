@extends('layouts.default')
<!-- スタッフ一覧画面 -->
<!-- タイトル -->
@section('title','ログイン')

<!-- css読み込み -->
@section('css')
<link rel="stylesheet" href="{{ asset('/css/admin_staff_list.css')  }}">
@endsection

<!-- 本体 -->
@section('content')

@include('components.admin_header')
<div class="container">
    <h1 class="title">スタッフ一覧</h1>
    <table class="user_table">
        <thead>
            <tr class="table_row">
                <th class="table-header_user-name">名前</th>
                <th class="table-header_email">メールアドレス</th>
                <th class="table-header_detail">月次勤怠</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr class="table_row">
                <td class="table--content">
                    {{ $user->name }}
                </td>
                <td class="table--content">
                    {{ $user->email }}
                </td>
                <td class="table--content">
                    <a href="{{ url('/admin_staff/' . $user->id) }}" class="detail_link">詳細</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection