<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case BankTransfer = 'bank_transfer';
    case ShamCash = 'sham_cash';

    public function isCash(): bool
    {
        return $this === self::Cash;
    }
}
