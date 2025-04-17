<p>{{ $admin->name }} 様,</p>

<p>あなたのアカウントはロックされており、パスワードを変更する必要があります。以下の手順に従って、新しいパスワードを設定してください。</p>

<ol>
    <li>以下のリンクをクリックして、パスワード変更ページにアクセスしてください。<br>
        <a
            href="{{ route('management.auth.lock_password_change', ['admin_encrypt_email' => \Crypt::encrypt($admin->email)]) }}?create_token={{ \Crypt::encrypt(\Carbon\Carbon::now()->format('Y-m-d H:i:s')) }}">
            {{ route('management.auth.lock_password_change', ['admin_encrypt_email' => \Crypt::encrypt($admin->email)]) }}?create_token={{ \Crypt::encrypt(\Carbon\Carbon::now()->format('Y-m-d H:i:s')) }}
        </a>
    </li>
    <li>有効期限は{{ config('const.util.MANAGEMENT.LOCK_PASSWORD_CHANGE_EXPIRATION_TIME') }}分間です。
    </li>
    <li>新しいパスワードを入力し、確認のため再度入力してください。</li>
    <li>変更を保存してください。</li>
</ol>

@include('emails.common.footer')
