<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Operator = 'operator';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'ADMIN',
            self::Operator => 'OPERATOR',
            self::Customer => 'CUSTOMER',
        };
    }

    public function isStaff(): bool
    {
        return in_array($this, [self::Admin, self::Operator], true);
    }
}
