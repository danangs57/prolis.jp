<!-- Start Generation Here -->
<p>会員よりお問い合わせが届きました。</p>

<p>お名前: {{ $user_contact->user->name }}</p>
<p>タイトル : {{ $user_contact->subject }}</p>
<p>お問い合わせ内容:</p>
<p>{!! nl2br(e($user_contact->message)) !!}</p>

<p>確認URL:</p>
<p>{{ route('management.user_contact.edit', \Crypt::encrypt($user_contact->id)) }}
</p>

@include('emails.common.footer')
