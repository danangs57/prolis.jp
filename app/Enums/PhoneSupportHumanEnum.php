<?php

namespace App\Enums;

enum PhoneSupportHumanEnum: int
{
    case SELF = 1;           // 本人
    case HUSBAND = 2;        // ご主人様
    case WIFE = 3;           // 奥様
    case SON = 4;            // ご子息
    case DAUGHTER = 5;       // お嬢様
    case C_ONLY = 6;         // Cのみ
    case ABSENT_REMAINING = 7; // 留守残
    case ABSENT_PHONE_OFF = 8; // 留守電切

    /**
     * 日本語のラベルを取得
     */
    public function label(): string
    {
        return match ($this) {
            self::SELF => '本人',
            self::HUSBAND => 'ご主人様',
            self::WIFE => '奥様',
            self::SON => 'ご子息',
            self::DAUGHTER => 'お嬢様',
            self::C_ONLY => 'Cのみ',
            self::ABSENT_REMAINING => '留守残',
            self::ABSENT_PHONE_OFF => '留守電切',
        };
    }
}
