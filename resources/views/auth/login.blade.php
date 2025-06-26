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
                    <p class="input-label blue">メールアドレス</p>
                    <p class="input-area">
                        <input name="email" type="text">
                    </p>
                    <p class="input-label blue">パスワード</p>
                    <p class="input-area">
                        <input name="password" type="password">
                    </p>
                    <button class="basic-btn active" type="submit"
                        style="margin:30px auto 20px auto;width:300px">
                        <i class="bi bi-door-open"></i>
                        ログイン</button>
                </form>
            </div>
        </div>
    </div>
</x-managements.container>
