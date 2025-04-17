<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mail_data;
    /**
     * コンストラクタ
     */
    public function __construct($mail_data)
    {
        $this->mail_data = $mail_data;
    }

    /**
     * メールの構成を指定
     */
    public function build()
    {
        return $this->subject('【' . config('const.util.COMPANY.NAME') . '】お問い合わせが届きました')
            ->view('emails.contact')
            ->with([
                'mail_data' => $this->mail_data
            ]);
    }
}
