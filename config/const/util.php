<?php
//TODO: ここに定数を追加。見直しが必要になる。

use App\Models\User;

return [
    'PAGE_NATION_COUNT' => 100,
    'LOGIN_LOG_PAGE_COUNT' => 30,
    'ADMIN' => [
        'HEARTBEAT_INTERVAL_SECONDS' => 5,
        'HEARTBEAT_TIMEOUT_SECONDS' => 900, // 15分
        'INACTIVITY_TIMEOUT_MINUTES' => 60,
        'ACTIVE_WINDOW_MINUTES' => 0.5,
    ],
];
