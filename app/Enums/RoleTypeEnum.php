<?php

namespace App\Enums;

enum RoleTypeEnum: int
{
    case MANAGER = 1;      // マスター管理者
    case SUB_MANAGER = 2;  // サブ管理者
    case LEADER = 3;       // リーダー
    case GENERAL = 4;      // 一般

    /**
     * 日本語のラベルを取得
     */
    public function label(): string
    {
        return match ($this) {
            self::MANAGER => 'マスター管理者',
            self::SUB_MANAGER => 'サブ管理者',
            self::GENERAL => '一般',
            self::LEADER => 'リーダー',
        };
    }
}
