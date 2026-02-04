<?php

namespace App\Enums;

enum AdminEmploymentTypeEnum: int
{
    case EMPLOYEE = 1;      // 正社員
    case CONTRACT = 2;      // 業務委託

    public function label(): string
    {
        return match ($this) {
            self::EMPLOYEE => '正社員',
            self::CONTRACT => '業務委託',
        };
    }
}
