<p>お問い合わせが届きました。</p>

<p>お名前: {{ $mail_data['name'] }}</p>
<p>メールアドレス: {{ $mail_data['email'] }}</p>
<p>お問い合わせ内容:</p>
<p>{{ $mail_data['content'] }}</p>

@include('emails.common.footer')
