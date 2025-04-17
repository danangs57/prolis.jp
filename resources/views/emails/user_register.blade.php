<p>【本登録のお願い】</p>
<p>仮会員の登録をさせていただきました。</p>
<p>現在、お客様の会員情報は仮登録の状態です。本登録を完了することで、すべてのサービスをご利用いただけます。</p>
<p>以下のリンクより、本登録を完了してください。</p>
<p>
    <a
        href="{{ route('user.auth.sign_up', ['encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s')), 'user_encrypt_email' => \Crypt::encrypt($user->email)]) }}">
        {{ route('user.auth.sign_up', ['encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s')), 'user_encrypt_email' => \Crypt::encrypt($user->email)]) }}
    </a>
</p>
<p>※このリンクの有効期限は{{ config('const.util.SIGN_UP_EXPIRATION_TIME') }}時間です。期限内に完了してください
</p>
<p>完了できなかった場合、お手数ですが下記のサポート窓口にお問い合わせください。</p>
@include('emails.common.footer')
