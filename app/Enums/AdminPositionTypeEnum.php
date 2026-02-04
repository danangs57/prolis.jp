<?php

namespace App\Enums;

enum AdminPositionTypeEnum: int
{
    case OFFICE = 1;           // 事務
    case SALES = 2;            // 営業
    case CHIEF = 3;            // 主任
    case DEPUTY_MANAGER = 4;   // 課長代理
    case MANAGER = 5;          // 課長
    case DEPUTY_GENERAL = 6;   // 次長
    case GENERAL = 7;          // 部長
    case DEPUTY_BRANCH = 8;    // 支社長代理
    case BRANCH_MANAGER = 9;   // 支社長

    public function label(): string
    {
        return match ($this) {
            self::OFFICE => '事務',
            self::SALES => '営業',
            self::CHIEF => '主任',
            self::DEPUTY_MANAGER => '課長代理',
            self::MANAGER => '課長',
            self::DEPUTY_GENERAL => '次長',
            self::GENERAL => '部長',
            self::DEPUTY_BRANCH => '支社長代理',
            self::BRANCH_MANAGER => '支社長',
        };
    }
}
