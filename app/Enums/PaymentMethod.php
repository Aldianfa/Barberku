<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case QRIS = 'qris';
    case DEBIT = 'debit';
    case CREDIT_CARD = 'credit_card';
    case EWALLET = 'ewallet';
    case CHANGE = 'change';
}
