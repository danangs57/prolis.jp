<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\Management\MailSendExecutionController;

class MailSendCommand extends Command
{
    // コマンド名
    protected $signature = 'mail:send-execution';

    // 説明（`php artisan list` で表示される）
    protected $description = 'メール送信処理を手動実行するコマンド';

    public function handle()
    {
        app(MailSendExecutionController::class)->mail_send_execution();
        $this->info('メール送信処理が実行されました。');
    }
}
