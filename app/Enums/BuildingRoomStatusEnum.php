<?php

namespace App\Enums;

enum BuildingRoomStatusEnum: int
{
    case NO_CONNECTION = 1;      // 不通
    case COMPLAINT = 2;          // クレーム
    case LONG_TALK = 3;          // 話込
    case RE_APPOINTMENT = 4;     // 再アポ
    case PROSPECT = 5;           // 見込
    case AGENCY_CONTRACT = 6;    // 媒介契約
    case CONTRACT = 7;           // 成約
    case SOLD = 8;               // 売却済
    case TEL_FORBIDDEN = 9;      // TEL禁
    case BUYER = 10;             // 買客
    case PAYMENT_WAITING = 11;   // 決済待ち
    case SELF_MANAGEMENT = 12;   // 自社管理
    case REGISTER_COPY_OBTAINED = 13; // 謄本取得済み

    /**
     * 日本語のラベルを取得
     */
    public function label(): string
    {
        return match ($this) {
            self::NO_CONNECTION => '不通',
            self::COMPLAINT => 'クレーム',
            self::LONG_TALK => '話込',
            self::RE_APPOINTMENT => '再アポ',
            self::PROSPECT => '見込',
            self::AGENCY_CONTRACT => '媒介契約',
            self::CONTRACT => '成約',
            self::SOLD => '売却済',
            self::TEL_FORBIDDEN => 'TEL禁',
            self::BUYER => '買客',
            self::PAYMENT_WAITING => '決済待ち',
            self::SELF_MANAGEMENT => '自社管理',
            self::REGISTER_COPY_OBTAINED => '謄本取得済み',
        };
    }

    /**
     * type
     */
    public function type(): string
    {
        return match ($this) {
            self::NO_CONNECTION => 'continuation',
            self::COMPLAINT => 'completed',
            self::LONG_TALK => 'continuation',
            self::RE_APPOINTMENT => 'continuation',
            self::PROSPECT => 'continuation',
            self::AGENCY_CONTRACT => 'completed',
            self::CONTRACT => 'completed',
            self::SOLD => 'completed',
            self::TEL_FORBIDDEN => 'completed',
            self::BUYER => 'completed',
            self::PAYMENT_WAITING => 'continuation',
            self::SELF_MANAGEMENT => 'completed',
            self::REGISTER_COPY_OBTAINED => 'completed',
        };
    }

    /**
     * 日本語のラベルを取得
     */
    public function bg_class(): string | null
    {
        return match ($this) {
            self::NO_CONNECTION => null,
            self::COMPLAINT => 'warning',
            self::LONG_TALK => null,
            self::RE_APPOINTMENT => null,
            self::PROSPECT => null,
            self::AGENCY_CONTRACT => null,
            self::CONTRACT => null,
            self::SOLD => null,
            self::TEL_FORBIDDEN => null,
            self::BUYER => null,
            self::PAYMENT_WAITING => null,
            self::SELF_MANAGEMENT => null,
            self::REGISTER_COPY_OBTAINED => null,
        };
    }
}
