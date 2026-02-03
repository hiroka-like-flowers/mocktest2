@extends('layouts.default')

@section('css')
<link rel="stylesheet" href="{{ asset('/css/auth/mail.css')  }}">
@endsection

@section('content')
@include('components.user_header')
<div class="mail_notice--div">
    <div class="mail_notice--header">
        <p class="notice_header--p">登録していただいたメールアドレスに認証メールを送付しました。<br />
        メール認証を完了してください。</p>
    </div>

    <div class="mail_notice--content">
        <p class="alert_resend--p">
            <form class="mail_resend--form" method="POST" action="/user_login.blade.php">
                <!-- actionはroute('verification.send')で入れる -->
                @csrf
                <button type="submit" class="mail_resend--button">認証はこちらから</button>
            </form>
        </p>
        <a href="" class="mail_resend">認証メールを再送する</a>
    </div>
</div>
@endsection