<?php

namespace App\Enums;

enum PrefTypeEnum: int
{
    case HOKKAIDO = 1;    // 北海道
    case AOMORI = 2;      // 青森県
    case IWATE = 3;       // 岩手県
    case MIYAGI = 4;      // 宮城県
    case AKITA = 5;       // 秋田県
    case YAMAGATA = 6;    // 山形県
    case FUKUSHIMA = 7;   // 福島県
    case IBARAKI = 8;     // 茨城県
    case TOCHIGI = 9;     // 栃木県
    case GUNMA = 10;      // 群馬県
    case SAITAMA = 11;    // 埼玉県
    case CHIBA = 12;      // 千葉県
    case TOKYO = 13;      // 東京都
    case KANAGAWA = 14;   // 神奈川県
    case NIIGATA = 15;    // 新潟県
    case TOYAMA = 16;     // 富山県
    case ISHIKAWA = 17;   // 石川県
    case FUKUI = 18;      // 福井県
    case YAMANASHI = 19;  // 山梨県
    case NAGANO = 20;     // 長野県
    case GIFU = 21;       // 岐阜県
    case SHIZUOKA = 22;   // 静岡県
    case AICHI = 23;      // 愛知県
    case MIE = 24;        // 三重県
    case SHIGA = 25;      // 滋賀県
    case KYOTO = 26;      // 京都府
    case OSAKA = 27;      // 大阪府
    case HYOGO = 28;      // 兵庫県
    case NARA = 29;       // 奈良県
    case WAKAYAMA = 30;   // 和歌山県
    case TOTTORI = 31;    // 鳥取県
    case SHIMANE = 32;    // 島根県
    case OKAYAMA = 33;    // 岡山県
    case HIROSHIMA = 34;  // 広島県
    case YAMAGUCHI = 35;  // 山口県
    case TOKUSHIMA = 36;  // 徳島県
    case KAGAWA = 37;     // 香川県
    case EHIME = 38;      // 愛媛県
    case KOCHI = 39;      // 高知県
    case FUKUOKA = 40;    // 福岡県
    case SAGA = 41;       // 佐賀県
    case NAGASAKI = 42;   // 長崎県
    case KUMAMOTO = 43;   // 熊本県
    case OITA = 44;       // 大分県
    case MIZUHO = 45;     // 宮崎県
    case KAGOSHIMA = 46;  // 鹿児島県
    case OKINAWA = 47;    // 沖縄県
    case OTHER = 48;      // その他

    /**
     * 日本語のラベルを取得
     */
    public function label(): string
    {
        return match ($this) {
            self::HOKKAIDO => '北海道',
            self::AOMORI => '青森県',
            self::IWATE => '岩手県',
            self::MIYAGI => '宮城県',
            self::AKITA => '秋田県',
            self::YAMAGATA => '山形県',
            self::FUKUSHIMA => '福島県',
            self::IBARAKI => '茨城県',
            self::TOCHIGI => '栃木県',
            self::GUNMA => '群馬県',
            self::SAITAMA => '埼玉県',
            self::CHIBA => '千葉県',
            self::TOKYO => '東京都',
            self::KANAGAWA => '神奈川県',
            self::NIIGATA => '新潟県',
            self::TOYAMA => '富山県',
            self::ISHIKAWA => '石川県',
            self::FUKUI => '福井県',
            self::YAMANASHI => '山梨県',
            self::NAGANO => '長野県',
            self::GIFU => '岐阜県',
            self::SHIZUOKA => '静岡県',
            self::AICHI => '愛知県',
            self::MIE => '三重県',
            self::SHIGA => '滋賀県',
            self::KYOTO => '京都府',
            self::OSAKA => '大阪府',
            self::HYOGO => '兵庫県',
            self::NARA => '奈良県',
            self::WAKAYAMA => '和歌山県',
            self::TOTTORI => '鳥取県',
            self::SHIMANE => '島根県',
            self::OKAYAMA => '岡山県',
            self::HIROSHIMA => '広島県',
            self::YAMAGUCHI => '山口県',
            self::TOKUSHIMA => '徳島県',
            self::KAGAWA => '香川県',
            self::EHIME => '愛媛県',
            self::KOCHI => '高知県',
            self::FUKUOKA => '福岡県',
            self::SAGA => '佐賀県',
            self::NAGASAKI => '長崎県',
            self::KUMAMOTO => '熊本県',
            self::OITA => '大分県',
            self::MIZUHO => '宮崎県',
            self::KAGOSHIMA => '鹿児島県',
            self::OKINAWA => '沖縄県',
            self::OTHER => '海外',
        };
    }

    /**
     * 日本語のラベルを取得
     */
    public function label_short(): string
    {
        return match ($this) {
            self::HOKKAIDO => '北海道',
            self::AOMORI => '青森',
            self::IWATE => '岩手',
            self::MIYAGI => '宮城',
            self::AKITA => '秋田',
            self::YAMAGATA => '山形',
            self::FUKUSHIMA => '福島',
            self::IBARAKI => '茨城',
            self::TOCHIGI => '栃木',
            self::GUNMA => '群馬',
            self::SAITAMA => '埼玉',
            self::CHIBA => '千葉',
            self::TOKYO => '東京',
            self::KANAGAWA => '神奈川',
            self::NIIGATA => '新潟',
            self::TOYAMA => '富山',
            self::ISHIKAWA => '石川',
            self::FUKUI => '福井',
            self::YAMANASHI => '山梨',
            self::NAGANO => '長野',
            self::GIFU => '岐阜',
            self::SHIZUOKA => '静岡',
            self::AICHI => '愛知',
            self::MIE => '三重',
            self::SHIGA => '滋賀',
            self::KYOTO => '京都',
            self::OSAKA => '大阪',
            self::HYOGO => '兵庫',
            self::NARA => '奈良',
            self::WAKAYAMA => '和歌山',
            self::TOTTORI => '鳥取',
            self::SHIMANE => '島根',
            self::OKAYAMA => '岡山',
            self::HIROSHIMA => '広島',
            self::YAMAGUCHI => '山口',
            self::TOKUSHIMA => '徳島',
            self::KAGAWA => '香川',
            self::EHIME => '愛媛',
            self::KOCHI => '高知',
            self::FUKUOKA => '福岡',
            self::SAGA => '佐賀',
            self::NAGASAKI => '長崎',
            self::KUMAMOTO => '熊本',
            self::OITA => '大分',
            self::MIZUHO => '宮崎',
            self::KAGOSHIMA => '鹿児島',
            self::OKINAWA => '沖縄',
            self::OTHER => '海外',
        };
    }

    public static function search_label(string $label)
    {
        foreach (self::cases() as $case) {
            if ($case->label() === $label || $case->label_short() === $label) {
                return $case->value;
            }
        }
        return null;
    }
}
