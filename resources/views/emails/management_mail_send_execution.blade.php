{!! $body !!}
<img src="{{ route('mail_open', \Crypt::encrypt($mail_send->id)) }}"
    style="display: none" width="1" height="1">
