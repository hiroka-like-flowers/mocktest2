<div>
    <!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->
</div>
<header class="header">
    <div class="header__logo">
        <a href="/"><img src="{{ asset('storage/logo.png') }}" alt="ロゴ"></a>
    </div>
    @if( !in_array(Route::currentRouteName(), ['register', 'login', 'verification.notice']) )
    <nav class="header__nav">
        <ul>
            <li class="header__nav-content">
                <a href="{{ route('attendance.index') }}">勤怠</a>
            </li>
            <li class="header__nav-content">
                <a href="{{ route('user.list') }}">勤怠一覧</a>
            </li>
            <li class="header__nav-content">
                <a href="{{ route('user.request.list') }}">申請</a>
            </li>
            <li class="header__nav-content">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="header__logout">ログアウト</button>
                </form>
            </li>
        </ul>
    </nav>
    @endif
</header>