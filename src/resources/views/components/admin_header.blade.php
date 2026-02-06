<div>
    <!-- Knowing is not enough; we must apply. Being willing is not enough; we must do. - Leonardo da Vinci -->
</div>
<header class="header">
    <div class="header__logo">
        <a href="/"><img src="{{ asset('storage/logo.png') }}" alt="ロゴ"></a>
    </div>
    @if( !in_array(Route::currentRouteName(), ['register', 'login', 'verification.notice']) )
    <nav class="header__nav">
        <ul>
            <li class="header__nav-content">
                <a href="{{ route('admin.attendance.list') }}">勤怠一覧</a>
            </li>
            <li class="header__nav-content">
                <a href="{{ route('admin.staff.list') }}">スタッフ一覧</a>
            </li>
            <li class="header__nav-content">
                <a href="{{ route('admin.request.list') }}">申請一覧</a>
            </li>
            <li class="header__nav-content">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="header__logout">ログアウト</button>
                </form>
            </li>
        </ul>
    </nav>
    @endif
</header>