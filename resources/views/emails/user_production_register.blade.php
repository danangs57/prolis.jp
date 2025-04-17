<p>{{ $user->name }} 様</p>
<p>{{ config('const.util.COMPANY.NAME') }}会員お申込みありがとうございます。</p>

<p>現在、お客様の会員情報は仮登録の状態です。本登録を完了することで、すべてのサービスをご利用いただけます。</p>

<p>以下のリンクをクリックして、本登録を完了してください。</p>

<p>
    <a
        href="{{ route('hp.register.production_register_process_complete', ['user_encrypt_id' => \Crypt::encrypt($user->id), 'encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s'))]) }}">
        {{ route('hp.register.production_register_process_complete', ['user_encrypt_id' => \Crypt::encrypt($user->id), 'encrypt_now_date' => \Crypt::encrypt(date('Y-m-d H:i:s'))]) }}
    </a>
</p>

<p>このリンクの有効期限は{{ config('const.util.SIGN_UP_EXPIRATION_TIME') }}時間です。期限内に登録を完了してください。
</p>
<p>完了できなかった場合、お手数ですが再度登録を行ってください。</p>
@include('emails.common.footer')
