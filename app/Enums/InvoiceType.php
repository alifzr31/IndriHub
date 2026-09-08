<?php

namespace App\Enums;

enum InvoiceType: string
{
    case DOWN_PAYMENT = 'down_payment';
    case SETTLEMENT = 'settlement';
    case FULL_PAYMENT = 'full_payment';
}
