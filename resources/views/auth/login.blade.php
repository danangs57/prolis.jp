<x-managements.container>
    <div class="login_container">
        <div class="login_container_in">
            <div class="login_container_back_white management">
                <p class="logo flex" style="justify-content: center;">
                    <img src="{{ asset('images/common/logo.svg') }}"
                        alt="Prolis" style="width: 100px;">
                </p>
                <form action="{{ route('auth.login_process') }}" method="POST">
                    @csrf
                    <div style="width: 300px;display:block;margin:0 auto;">
                        <p class="input-label blue">社員番号</p>
                        <p class="input-area">
                            <input name="employee_number" type="text">
                        </p>
                        <p class="input-label blue">パスワード</p>
                        <p class="input-area" style="position: relative;">
                            <input id="login-password" name="password"
                                type="password" style="padding-right: 40px;">
                            <button id="toggle-password" type="button"
                                aria-label="パスワード表示切替"
                                style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: none; border: none; padding: 0; cursor: pointer;">
                                <svg id="toggle-password-icon"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="20" height="20"
                                    viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path
                                        d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z" />
                                    <circle cx="12" cy="12"
                                        r="3" />
                                    <line id="toggle-password-slash"
                                        style="display: none;" x1="4"
                                        y1="20" x2="20"
                                        y2="4" />
                                </svg>
                            </button>
                        </p>
                        @if (session('error'))
                            <p class="warning-area" style="color: red;">
                                {{ session('error') }}</p>
                        @endif
                        <button class="basic-btn active" type="submit"
                            style="margin:30px auto 20px auto;width:150px">
                            <i class="bi bi-door-open"></i>
                            ログイン</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-managements.container>
