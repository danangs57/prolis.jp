<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Management\MailSendExecutionController;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('mail:send-execution', function () {
    app(MailSendExecutionController::class)->mail_send_execution();
    $this->info('メール送信処理が実行されました。');
})->describe('メール送信処理を手動実行するコマンド');
