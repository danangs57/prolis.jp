<p>{{ $user->name }} 様</p>

<p>このたびは、メールアドレスの変更を申請いただきありがとうございます。</p>

<p>以下のリンクをクリックして、新しいメールアドレスの確認を完了してください。</p>

<p>
    <a
        href="{{ route('user.profile.email_change', ['user_encrypt_email' => \Crypt::encrypt($change_email), 'encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s'))]) }}">
        {{ route('user.profile.email_change', ['user_encrypt_email' => \Crypt::encrypt($change_email), 'encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s'))]) }}
    </a>
</p>

<p>このリンクの有効期限は{{ config('const.util.EMAIL_CHANGE_EXPIRATION_TIME') }}時間です。期限内に確認を完了してください。
</p>
<p>完了できなかった場合、お手数ですがメールアドレスの再登録をお願いします。</p>

@include('emails.common.footer')
