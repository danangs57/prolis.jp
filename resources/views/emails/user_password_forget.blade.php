<p>このたびは、パスワード変更を申請いただきありがとうございます。</p>

<p>以下のリンクをクリックして、新しいパスワードの設定を完了してください。</p>

<p>
    <a
        href="{{ route('user.auth.password_forget_change', ['user_encrypt_email' => \Crypt::encrypt($user->email), 'encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s'))]) }}">
        {{ route('user.auth.password_forget_change', ['user_encrypt_email' => \Crypt::encrypt($user->email), 'encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s'))]) }}
    </a>
</p>

<p>このリンクの有効期限は{{ config('const.util.PASSWORD_RESET_EXPIRATION_TIME') }}分間です。期限内に変更手続きを完了してください。
</p>
<p>完了できなかった場合、お手数ですが再設定からやり直してください。</p>

@include('emails.common.footer')
